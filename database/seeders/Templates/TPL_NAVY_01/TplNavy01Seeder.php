<?php

namespace Database\Seeders\Templates\TPL_NAVY_01;

use Database\Seeders\Templates\BaseTemplateSeeder;
use Illuminate\Support\Facades\File;

class TplNavy01Seeder extends BaseTemplateSeeder
{
  protected function code(): string
  {
    return 'TPL-NAVY-01';
  }

  protected function name(): string
  {
    return 'Navy Floral Gold';
  }

  protected function config(): array
  {
    return File::json(__DIR__ . '/config.json');
  }

  protected function formSchema(): array
  {
    return File::json(__DIR__ . '/form-schema.json');
  }
}
