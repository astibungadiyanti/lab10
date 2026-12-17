<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $value = "")
    {
        $allowed = [
            "text", "number", "textarea",
            "select", "radio", "checkbox", "password"
        ];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "value" => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $field["value"];

            echo '<tr><td><label>' . $this->e($field["label"])
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4">'
                        . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '">';

                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$v === (string)$value)
                            ? ' selected' : '';

                        echo '<option value="' . $this->e($v) . '"'
                            . $selected . '>'
                            . $this->e($label) . '</option>';
                    }

                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$v === (string)$value)
                            ? ' checked' : '';

                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"'
                            . $checked . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $values = is_array($value) ? $value : [$value];

                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array($v, $values)
                            ? ' checked' : '';

                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"'
                            . $checked . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '">';
                    break;

                default:
                    echo '<input type="' . $field["type"]
                        . '" name="' . $name
                        . '" value="' . $this->e($value) . '">';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit)
            . '</button></td></tr>';

        echo '</table></form>';
    }
}
?>