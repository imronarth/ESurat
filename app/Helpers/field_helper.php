<?php

use App\Libraries\FormErrors;

function field_open(string $action, array $attrs = []): string
{
    if (!empty($attrs['files'])) {
        $attrs['enctype'] = 'multipart/form-data';
    }
    unset($attrs['files']);
    $html = form_open($action, $attrs + ['class' => 'form-horizontal']);
    return strpos($html, 'name="' . csrf_token() . '"') === false ? $html . csrf_field() : $html;
}

function field_label(string $name, string $label, bool $required = false): string
{
    return '<label class="col-sm-2 col-form-label" for="' . esc($name) . '">' . esc($label)
        . ($required ? '<span style="color:red">*</span>' : '') . '</label>';
}

function field_error(string $name): string
{
    return '<div class="invalid-feedback help-block">' . esc((new FormErrors())->getError($name)) . '</div>';
}

function field_control(string $type, string $name, array $attrs, array $options = []): string
{
    $label = field_label($name, $attrs['label'] ?? ucfirst($name), !empty($attrs['required']));
    $value = old($name, $attrs['value'] ?? '', false);
    unset($attrs['label'], $attrs['value'], $attrs['required']);
    $attrs += ['class' => 'form-control', 'id' => $name];
    $value = is_scalar($value) ? (string) $value : '';
    if ($type === 'select') {
        $control = form_dropdown($name, $options, $value, $attrs);
    } else {
        $control = form_input($name, $type === 'file' ? '' : $value, $attrs, $type);
    }
    $error = (new FormErrors())->hasError($name) ? ' has-error' : '';
    return '<div class="form-group' . $error . '">' . $label . '<div class="col-sm-10">'
        . $control . field_error($name) . '</div></div>';
}

function field_text(string $name, array $attrs = []): string
{
    return field_control('text', $name, $attrs);
}

function field_date(string $name, array $attrs = []): string
{
    return field_control('date', $name, $attrs);
}

function field_file(string $name, array $attrs = []): string
{
    return field_control('file', $name, $attrs);
}

function field_select(string $name, array $options, $selected = '', array $attrs = []): string
{
    return field_control('select', $name, $attrs + ['value' => $selected], $options);
}

function field_submit(string $label, string $icon): string
{
    return '<button type="submit" class="btn btn-primary"><i class="fa ' . esc($icon) . '"></i> '
        . esc($label) . '</button>';
}
