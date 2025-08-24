<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class UpdateCurrencyDisplays extends Command
{
    protected $signature = 'currency:update-displays';
    protected $description = 'Update all currency displays to use DZD';

    public function handle()
    {
        $viewsPath = resource_path('views/front');
        $files = File::allFiles($viewsPath);
        
        $replacements = [
            "@if(!session()->get('currency_symbol'))\n\t\t\t\t\t\t\t\t\t\t\t\t\t\${{ number_format(\$[\w->]+) }}\n\t\t\t\t\t\t\t\t\t\t\t\t@else\n\t\t\t\t\t\t\t\t\t\t\t\t\t{{ session()->get('currency_symbol') }}{{ number_format(\$[\w->]+\\*session()->get\('currency_value'\)(,\\d+)?) }}\n\t\t\t\t\t\t\t\t\t\t\t\t@endif" => "{{ \\App\\Helpers\\CurrencyHelper::formatPrice(\$$1) }}",
            "{{ session\('currency_symbol'\).*?\*session\(\s*'currency_value'\s*\)(,\s*\d+\s*)?\) }}" => "{{ \\App\\Helpers\\CurrencyHelper::formatPrice(\$$1) }}",
            "\${{ number_format\([^,)]+\) }}" => "{{ \\App\\Helpers\\CurrencyHelper::formatPrice(\$$1) }}",
        ];

        foreach ($files as $file) {
            $content = file_get_contents($file);
            $original = $content;
            
            foreach ($replacements as $pattern => $replacement) {
                $content = preg_replace("/$pattern/", $replacement, $content);
            }
            
            if ($content !== $original) {
                file_put_contents($file, $content);
                $this->info("Updated: " . $file->getRelativePathname());
            }
        }

        $this->info('Currency display updates completed!');
        return 0;
    }
}
