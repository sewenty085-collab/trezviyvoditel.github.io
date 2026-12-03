// Based on shadcn/ui's new-york-v4 input and field registry items (MIT).
// The site styles their data slots directly in site.css.
export function Input({ type = 'text', ...props }) {
  return <input type={type} data-slot="input" {...props} />;
}

export function FieldSet(props) {
  return <fieldset data-slot="field-set" {...props} />;
}

export function FieldLegend(props) {
  return <legend data-slot="field-legend" {...props} />;
}

export function FieldGroup(props) {
  return <div data-slot="field-group" {...props} />;
}

export function Field(props) {
  return <div role="group" data-slot="field" data-orientation="vertical" {...props} />;
}

export function FieldLabel(props) {
  return <label data-slot="field-label" {...props} />;
}

export function FieldDescription(props) {
  return <p data-slot="field-description" {...props} />;
}

export function FieldError({ children, ...props }) {
  return children ? <div role="alert" data-slot="field-error" {...props}>{children}</div> : null;
}
