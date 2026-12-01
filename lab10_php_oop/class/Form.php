<?php
/**
 * Class Form - class library untuk membuat form HTML secara dinamis.
 *
 * Tipe field: text, textarea, select, radio, checkbox, password, date, email.
 * Fitur tambahan: atribut required, nilai default, mengisi ulang nilai
 * (setValues) dan menampilkan pesan kesalahan per field (setErrors).
 * Seluruh nilai yang dicetak di-escape dengan htmlspecialchars.
 */
class Form
{
    private $fields = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;
    private $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * Menambah field ke form.
     * $extra: ["required" => bool, "default" => nilai awal, "placeholder" => teks]
     */
    public function addField($name, $label, $type = "text", $options = [], $extra = [])
    {
        if (!in_array($type, $this->allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"        => $name,
            "label"       => $label,
            "type"        => $type,
            "options"     => $options,
            "required"    => !empty($extra["required"]),
            "default"     => $extra["default"] ?? "",
            "placeholder" => $extra["placeholder"] ?? ""
        ];
    }

    // Mengisi ulang form (mis. data dari database atau input POST sebelumnya).
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    // Pesan kesalahan per field: ["nama_field" => "pesan"].
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function currentValue($field)
    {
        $name = $field["name"];
        $value = array_key_exists($name, $this->values) ? $this->values[$name] : $field["default"];

        if ($field["type"] === "checkbox") {
            if (!is_array($value)) {
                $value = ($value === "" || $value === null) ? [] : [$value];
            }
            return array_map("strval", array_values(array_filter($value, "is_scalar")));
        }
        return is_scalar($value) ? (string)$value : "";
    }

    public function render()
    {
        $html  = '<form action="' . $this->e($this->action) . '" method="POST" class="form">';
        $html .= '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name     = $this->e($field["name"]);
            $id       = "f_" . $name;
            $type     = $field["type"];
            $value    = $this->currentValue($field);
            $required = $field["required"] ? " required" : "";
            $mark     = $field["required"] ? ' <span class="req">*</span>' : "";
            $for      = in_array($type, ["radio", "checkbox"], true) ? "" : ' for="' . $id . '"';

            $html .= '<tr><td><label' . $for . '>' . $this->e($field["label"]) . $mark . '</label></td><td>';

            switch ($type) {
                case "textarea":
                    $html .= '<textarea id="' . $id . '" name="' . $name . '" rows="6"' . $required . '>'
                           . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    $html .= '<select id="' . $id . '" name="' . $name . '"' . $required . '>';
                    foreach ($field["options"] as $v => $text) {
                        $selected = ((string)$value === (string)$v) ? " selected" : "";
                        $html .= '<option value="' . $this->e($v) . '"' . $selected . '>'
                               . $this->e($text) . '</option>';
                    }
                    $html .= '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $text) {
                        $checked = ((string)$value === (string)$v) ? " checked" : "";
                        $html .= '<label class="choice"><input type="radio" name="' . $name
                               . '" value="' . $this->e($v) . '"' . $checked . $required . '> '
                               . $this->e($text) . '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $text) {
                        $checked = in_array((string)$v, $value, true) ? " checked" : "";
                        $html .= '<label class="choice"><input type="checkbox" name="' . $name
                               . '[]" value="' . $this->e($v) . '"' . $checked . '> '
                               . $this->e($text) . '</label> ';
                    }
                    break;

                case "password":
                    $html .= '<input type="password" id="' . $id . '" name="' . $name . '"' . $required . '>';
                    break;

                default: // text, date, email
                    $html .= '<input type="' . $type . '" id="' . $id . '" name="' . $name . '"'
                           . ' value="' . $this->e($value) . '"';
                    if ($field["placeholder"] !== "") {
                        $html .= ' placeholder="' . $this->e($field["placeholder"]) . '"';
                    }
                    $html .= $required . '>';
            }

            if (isset($this->errors[$field["name"]])) {
                $html .= '<div class="error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            $html .= '</td></tr>';
        }

        $html .= '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        $html .= '</table></form>';
        return $html;
    }

    public function displayForm()
    {
        echo $this->render();
    }
}
?>
