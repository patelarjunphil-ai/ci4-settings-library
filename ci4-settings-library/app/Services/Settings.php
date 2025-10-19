<?php

namespace App\Services;

use CodeIgniter\Model;

class Settings
{
    protected $model;

    public function __construct()
    {
        $this->model = new class extends Model {
            protected $table = 'settings';
            protected $primaryKey = 'id';
            protected $allowedFields = ['key', 'value'];
        };
    }

    public function get(string $key, $default = null)
    {
        $setting = $this->model->where('key', $key)->first();
        return $setting ? $setting['value'] : $default;
    }

    public function set(string $key, $value)
    {
        $setting = $this->model->where('key', $key)->first();

        if ($setting) {
            $this->model->update($setting['id'], ['value' => $value]);
        } else {
            $this->model->insert(['key' => $key, 'value' => $value]);
        }
    }

    public function all(): array
    {
        $settings = $this->model->findAll();
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['key']] = $setting['value'];
        }
        return $result;
    }
}
