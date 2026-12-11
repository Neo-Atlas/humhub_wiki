<?php

namespace humhub\modules\wiki\services;

class OverviewNumbering
{
    private array $levels = [];

    public function next(int $level): string
    {
        while (array_key_last($this->levels) > $level) {
            array_pop($this->levels);
        }
        $this->levels[$level] = ($this->levels[$level] ?? 0) + 1;

        return implode('.', $this->levels);
    }
}
