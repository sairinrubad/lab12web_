<?php
/** Class Form - helper pembuat elemen form sederhana (Praktikum 10). */
class Form
{
    public static function input(string $name, string $label, string $value = '', string $type = 'text'): string
    {
        $v = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        return "<label for=\"$name\">$label</label><input type=\"$type\" id=\"$name\" name=\"$name\" value=\"$v\" required>";
    }

    public static function textarea(string $name, string $label, string $value = ''): string
    {
        $v = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        return "<label for=\"$name\">$label</label><textarea id=\"$name\" name=\"$name\" required>$v</textarea>";
    }
}
