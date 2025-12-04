<?php

namespace App\Kernel\Validator;

class Validator implements ValidatorInterface
{
    private array $errors = [];
    private array $data;
    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];
        $this->data = $data;
        foreach ($rules as $key => $rule) {
            $rules1 = $rule;

            foreach ($rules1 as $rule1) {
                $rule = explode(':', $rule1);

                $ruleName = $rule[0];
                $ruleValue = null;
                if (isset($rule[1])) {
                    $ruleValue = $rule[1];
                }

                $error = $this->validateRule($key, $ruleName, $ruleValue);

                if ($error) {
                    $this->errors[$key][] = $error;
                }
            }
        }
        return empty($this->errors);
    }

    private function validateRule(string $key, string $ruleName, string $ruleValue = null): string|false
    {
        $value = $this->data[$key];

        switch ($ruleName) {
            case 'required':
                if (empty($value)) {
                    return 'Необходимо заполнить';
                }
                break;
            case 'min':
                if (strlen($value) < $ruleValue) {
                    return "Короче $ruleValue символов";
                }
                break;
            case 'max':
                if (strlen($value) > $ruleValue) {
                    return "Длиннее $ruleValue символов";
                }
                break;
            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    return "Некорректный адрес эл. почты";
                }
                break;
        }
        return false;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

}