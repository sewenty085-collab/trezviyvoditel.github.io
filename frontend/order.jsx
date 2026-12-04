import { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { Field, FieldDescription, FieldError, FieldGroup, FieldLabel, FieldLegend, FieldSet, Input } from './ui.jsx';

const serviceLabels = { driver: 'Трезвый водитель', transfer: 'Перегон автомобилей' };
const definitions = {
  driver: [
    { name: 'name', label: 'Имя', placeholder: 'Как к Вам обращаться', autoComplete: 'section-driver name', min: 2, max: 80 },
    { name: 'phone', label: 'Телефон', placeholder: '+7 (___) ___-__-__', type: 'tel', autoComplete: 'section-driver tel', max: 40 },
    { name: 'origin', label: 'Адрес подачи', placeholder: 'Город, улица и дом', min: 3, max: 180 },
    { name: 'destination', label: 'Адрес назначения', placeholder: 'Город, улица и дом', min: 3, max: 180 },
    { name: 'when', label: <>Дата и время по <strong className="accent">Москве</strong></>, type: 'datetime-local', wide: true, optional: true, hint: 'Оставьте поле пустым, если водитель нужен как можно скорее.' },
  ],
  transfer: [
    { name: 'vehicle', label: 'Марка и модель автомобиля', placeholder: 'Например, Mercedes-Benz E‑класс', min: 2, max: 120, wide: true },
    { name: 'origin', label: 'Город отправления', placeholder: 'Например, Тула', min: 2, max: 120 },
    { name: 'destination', label: 'Город назначения', placeholder: 'Например, Казань', min: 2, max: 120 },
    { name: 'when', label: 'Желаемая дата', type: 'date' },
    { name: 'phone', label: 'Телефон для связи', placeholder: '+7 (___) ___-__-__', type: 'tel', autoComplete: 'section-transfer tel', max: 40 },
  ],
};

const emptyFeedback = { message: '', fields: {}, error: false };
const dateFormatter = new Intl.DateTimeFormat('en-GB', {
  timeZone: 'Europe/Moscow',
  year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit',
  hourCycle: 'h23',
});

function currentDateLimit(type) {
  if (type !== 'date' && type !== 'datetime-local') return undefined;
  const parts = Object.fromEntries(dateFormatter.formatToParts(new Date()).map(({ type: part, value }) => [part, value]));
  const date = parts.year + '-' + parts.month + '-' + parts.day;
  return type === 'date' ? date : date + 'T' + parts.hour + ':' + parts.minute;
}

function validate(service, fields) {
  const errors = {};
  for (const field of definitions[service]) {
    const value = (fields[field.name] || '').trim();
    if (!value && field.optional) continue;

    if (!value) {
      errors[field.name] = 'Заполните это поле.';
      continue;
    }

    if (field.type === 'tel' && !/^\+?[0-9]{10,15}$/.test(value.replace(/[ ()\u00a0\u202f\u2010-\u2015-]/g, ''))) {
      errors[field.name] = 'Укажите телефон с кодом города или страны.';
    } else if (field.min && [...value].length < field.min) {
      errors[field.name] = 'Укажите не менее ' + field.min + ' символов.';
    } else if (field.name === 'when' && value < currentDateLimit(field.type)) {
      errors[field.name] = field.type === 'date' ? 'Укажите сегодняшнюю или будущую дату.' : 'Укажите текущее или будущее время.';
    }
  }
  if (!fields.accept) errors.accept = 'Подтвердите согласие для отправки заявки.';
  return errors;
}

function TextField({ field, service, value, onChange, error }) {
  const id = 'order-' + service + '-' + field.name;
  const note = error ? id + '-error' : field.hint ? id + '-hint' : undefined;
  return (
    <Field data-invalid={error ? 'true' : undefined} className={field.wide ? 'field-wide' : undefined}>
      <FieldLabel htmlFor={id}>{field.label}</FieldLabel>
      <Input
        id={id} name={field.name} value={value || ''} onChange={onChange}
        type={field.type} placeholder={field.placeholder} autoComplete={field.autoComplete}
        minLength={field.min} maxLength={field.max} min={currentDateLimit(field.type)}
        required={!field.optional} aria-invalid={Boolean(error)} aria-describedby={note}
      />
      {field.hint && <FieldDescription id={id + '-hint'}>{field.hint}</FieldDescription>}
      <FieldError id={id + '-error'}>{error}</FieldError>
    </Field>
  );
}

function OrderForm({ section, phone }) {
  const [service, setService] = useState(section.dataset.requestedService || 'driver');
  const [drafts, setDrafts] = useState({ driver: {}, transfer: {} });
  const [feedback, setFeedback] = useState(emptyFeedback);
  const [pending, setPending] = useState(false);
  const attempt = useRef(null);
  const sending = useRef(false);
  const formRef = useRef(null);
  const draft = drafts[service];

  function chooseService(value) {
    if (sending.current) return;
    setService(value);
    setFeedback(emptyFeedback);
  }

  useEffect(() => {
    const handleOrder = (event) => chooseService(event.detail);
    section.addEventListener('pilot:service', handleOrder);
    if (section.dataset.requestedService) chooseService(section.dataset.requestedService);
    return () => section.removeEventListener('pilot:service', handleOrder);
  }, [section]);

  function updateField(event) {
    const input = event.currentTarget;
    const key = input.name;
    const value = input.type === 'checkbox' ? input.checked : input.value;
    setDrafts((current) => ({ ...current, [service]: { ...current[service], [key]: value } }));
    setFeedback((previous) => ({
      message: '',
      error: false,
      fields: { ...previous.fields, [key]: undefined },
    }));
  }

  function report(message, fields = {}) {
    setFeedback({ message, fields, error: true });
    const first = Object.keys(fields)[0];
    if (first) requestAnimationFrame(() => formRef.current?.elements.namedItem(first)?.focus());
  }

  async function submit(event) {
    event.preventDefault();
    if (sending.current) return;

    const fields = validate(service, draft);
    if (Object.keys(fields).length) {
      report('Проверьте выделенные поля.', fields);
      return;
    }

    const data = Object.fromEntries(definitions[service].map(({ name }) => [name, (draft[name] || '').trim()]));
    const payload = {
      ...data,
      service,
      accept: Boolean(draft.accept),
      website: new FormData(event.currentTarget).get('website'),
    };
    const signature = JSON.stringify(payload);
    if (attempt.current?.signature !== signature) {
      const requestId = [...crypto.getRandomValues(new Uint8Array(16))].map((byte) => byte.toString(16).padStart(2, '0')).join('');
      attempt.current = { signature, requestId };
    }

    sending.current = true;
    setPending(true);
    setFeedback(emptyFeedback);
    try {
      const response = await fetch('/api/lead.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ...payload, requestId: attempt.current.requestId }),
        signal: AbortSignal.timeout(15000),
      });
      const result = await response.json();
      if (!response.ok || !result.ok) {
        report(result.message || 'Не удалось отправить заявку. Попробуйте ещё раз.', result.fields);
        return;
      }

      setDrafts((current) => ({ ...current, [service]: {} }));
      attempt.current = null;
      setFeedback({
        message: result.preview
          ? 'Тестовая заявка принята. Доставка письма включается при подключении почты на хостинге.'
          : 'Заявка отправлена. Менеджер свяжется с Вами по указанному номеру.',
        error: false,
        fields: {},
      });
      if (!result.preview) document.dispatchEvent(new CustomEvent('pilot:goal', { detail: 'order_sent_' + service }));
    } catch {
      report('Связь прервалась. Попробуйте ещё раз или позвоните нам ' + phone + '.');
    } finally {
      sending.current = false;
      setPending(false);
    }
  }

  return (
    <form ref={formRef} onSubmit={submit} noValidate aria-busy={pending}>
      <FieldSet className="service-toggle" disabled={pending}>
        <FieldLegend className="visually-hidden">Выберите услугу</FieldLegend>
        {Object.entries(serviceLabels).map(([key, label]) => (
          <label key={key}>
            <input type="radio" name="service" value={key} checked={service === key} onChange={() => chooseService(key)} />
            {key === 'transfer' ? <strong className="accent">{label}</strong> : label}
          </label>
        ))}
      </FieldSet>

      <FieldSet className="form-data" disabled={pending}>
        <FieldGroup className="form-fields" key={service}>
          {definitions[service].map((field) => (
            <TextField key={field.name} field={field} service={service} value={draft[field.name]} error={feedback.fields[field.name]} onChange={updateField} />
          ))}
        </FieldGroup>
        <div className="visually-hidden" aria-hidden="true">
          <label htmlFor="order-website">Ваш сайт</label>
          <input id="order-website" type="text" name="website" tabIndex={-1} autoComplete="off" />
        </div>
        <div className="consent">
          <input id="order-accept" name="accept" type="checkbox" checked={Boolean(draft.accept)}
            onChange={updateField} required aria-invalid={Boolean(feedback.fields.accept)}
            aria-describedby={feedback.fields.accept ? 'order-accept-error' : undefined} />
          <div>
            <label htmlFor="order-accept">Согласен на обработку данных для ответа на заявку.</label>{' '}
            <a href="/privacy/" target="_blank" rel="noopener">Как используются данные</a>
          </div>
          <FieldError className="consent-note" id="order-accept-error">{feedback.fields.accept}</FieldError>
        </div>
      </FieldSet>
      <button className="button button-emerald submit-order" type="submit" disabled={pending}>
        {pending ? 'Отправляем заявку…' : 'Отправить заявку'}
      </button>
      <p className={feedback.error ? 'form-message is-error' : 'form-message'} role="status">{feedback.message}</p>
    </form>
  );
}

const mount = document.getElementById('order-app');
if (mount) createRoot(mount).render(<OrderForm section={mount.closest('section')} phone={mount.dataset.phone} />);
