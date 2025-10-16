<?php

namespace App\Services;

use App\Models\ContractTemplate;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Dompdf\Dompdf;
use Dompdf\Options;

class ContractRenderer
{
    public function render(ContractTemplate $template, array $variables = []): string
    {
        $blade = Blade::render($template->body_md, $variables);

        return Str::markdown($blade);
    }

    public function toPdf(string $html): string
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->render();

        $output = $dompdf->output();

        $disk = config('services.contracts.storage_disk', 'local');
        $path = 'contracts/'.uniqid('contract_', true).'.pdf';

        Storage::disk($disk)->put($path, $output);

        return $path;
    }
}
