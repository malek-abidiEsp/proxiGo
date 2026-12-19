<?php
namespace App\Core;

/** Validation côté serveur (PHP). Même logique côté client : assets/js/validation.js */
class Validator
{
    private array $errors = [];

    public function required(string $f, $v, string $label): self
    {
        if (trim((string)$v) === '') $this->errors[$f] = "$label est obligatoire.";
        return $this;
    }
    public function length(string $f, $v, string $label, int $min, int $max): self
    {
        $l = mb_strlen(trim((string)$v));
        if (!isset($this->errors[$f]) && ($l < $min || $l > $max))
            $this->errors[$f] = "$label doit contenir entre $min et $max caractères.";
        return $this;
    }
    public function email(string $f, $v, string $label): self
    {
        if (!isset($this->errors[$f]) && !filter_var($v, FILTER_VALIDATE_EMAIL))
            $this->errors[$f] = "$label n'est pas valide.";
        return $this;
    }
    public function regex(string $f, $v, string $pattern, string $msg): self
    {
        if (!isset($this->errors[$f]) && !preg_match($pattern, (string)$v)) $this->errors[$f] = $msg;
        return $this;
    }
    public function number(string $f, $v, string $label, float $min): self
    {
        if (isset($this->errors[$f])) return $this;
        if (!is_numeric($v)) $this->errors[$f] = "$label doit être un nombre.";
        elseif ((float)$v < $min) $this->errors[$f] = "$label doit être supérieur ou égal à $min.";
        return $this;
    }
    public function integer(string $f, $v, string $label, int $min): self
    {
        if (isset($this->errors[$f])) return $this;
        if (filter_var($v, FILTER_VALIDATE_INT) === false || (int)$v < $min)
            $this->errors[$f] = "$label doit être un entier supérieur ou égal à $min.";
        return $this;
    }
    public function in(string $f, $v, array $allowed, string $label): self
    {
        if (!isset($this->errors[$f]) && !in_array($v, $allowed, true)) $this->errors[$f] = "$label est invalide.";
        return $this;
    }
    public function add(string $f, string $msg): self { $this->errors[$f] = $msg; return $this; }
    public function fails(): bool { return !empty($this->errors); }
    public function errors(): array { return $this->errors; }
}
