<?php

namespace Database\Seeders\Templates;

use App\Models\Template;
use Illuminate\Database\Seeder;

abstract class BaseTemplateSeeder extends Seeder
{
    abstract protected function code(): string;
    abstract protected function name(): string;
    abstract protected function config(): array;
    abstract protected function formSchema(): array;

    public function run(): void
    {
        Template::firstOrCreate(
            [
                'code' => $this->code(),
            ],
            [
                'name'        => $this->name(),
                'config'      => $this->config(),
                'form_schema' => $this->formSchema(),
            ]
        );
    }
}
