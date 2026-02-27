<?php

namespace FriendsOfBotble\CreationDate\Supports;

class CreationDateManager
{
    /**
     * @var array<class-string, string>
     */
    protected array $models = [];

    public function registerModel(string $modelClass, string $label): static
    {
        $this->models[$modelClass] = $label;

        return $this;
    }

    /**
     * @return array<class-string, string>
     */
    public function getRegisteredModels(): array
    {
        return $this->models;
    }

    /**
     * @return array<class-string>
     */
    public function getEnabledModels(): array
    {
        $setting = setting('fob_creation_date_enabled_models');

        if ($setting === null) {
            return array_keys($this->models);
        }

        $enabled = json_decode($setting, true) ?: [];

        return array_intersect($enabled, array_keys($this->models));
    }

    public function isModelEnabled(string $modelClass): bool
    {
        if (! isset($this->models[$modelClass])) {
            return false;
        }

        return in_array($modelClass, $this->getEnabledModels());
    }
}
