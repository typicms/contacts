<?php

declare(strict_types=1);

namespace TypiCMS\Modules\Contacts\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use TypiCMS\Modules\Contacts\Models\Contact;
use TypiCMS\Modules\Core\Exports\EscapesFormulas;
use TypiCMS\Modules\Core\Filters\FilterOr;

/**
 * @implements WithMapping<Contact>
 */
class Export implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping, WithStrictNullComparison
{
    use EscapesFormulas;

    /** @return Collection<int, Contact> */
    public function collection(): Collection
    {
        return QueryBuilder::for(Contact::class)
            ->allowedSorts('created_at', 'name', 'email', 'message')
            ->allowedFilters(
                AllowedFilter::custom('name,email,message', new FilterOr),
            )
            ->get();
    }

    /**
     * @param  Contact  $row
     * @return array<int, mixed>
     */
    public function map(mixed $row): array
    {
        return [
            $row->created_at ? Date::dateTimeToExcel($row->created_at) : null,
            $row->updated_at ? Date::dateTimeToExcel($row->updated_at) : null,
            $row->locale,
            $this->escapeFormula($row->name),
            $this->escapeFormula($row->email),
            $this->escapeFormula($row->message),
        ];
    }

    /** @return array<int, string> */
    public function headings(): array
    {
        return [
            __('Created at'),
            __('Updated at'),
            __('Locale'),
            __('Name'),
            __('Email'),
            __('Message'),
        ];
    }

    /** @return array<string, string> */
    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_DATE_DATETIME,
            'B' => NumberFormat::FORMAT_DATE_DATETIME,
        ];
    }
}
