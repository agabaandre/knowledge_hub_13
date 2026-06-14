<?php

namespace App\Contracts\Settings;

interface SettingRepositoryInterface
{
    public function getActive(): ?object;

    /** @param  array<string, mixed>  $attributes */
    public function updateActive(array $attributes): object;

    /** @return array<string, mixed> */
    public function getAiConfiguration(): array;
}
