<?php
// app/Imports/RecipientsImport.php
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Row;

class RecipientsImport implements OnEachRow, WithHeadingRow
{
    protected $errors = [];
    protected $imported = 0;

    public function onRow(Row $row)
    {
        $row = $row->toArray();

        $phone = trim($row['phone'] ?? $row['phone_number'] ?? '');
        $first = $row['first_name'] ?? $row['first'] ?? null;
        $last = $row['last_name'] ?? $row['last'] ?? null;

        // Basic phone validation — normalize to E.164 if possible
        $phoneNormalized = preg_replace('/[^\d+]/', '', $phone);
        if (! preg_match('/^\+?[0-9]{7,15}$/', $phoneNormalized)) {
            $this->errors[] = "Invalid phone: {$phone}";
            return;
        }

        // upsert to avoid duplicates
        Recipient::updateOrCreate(
            ['phone' => $phoneNormalized],
            ['first_name' => $first, 'last_name' => $last]
        );

        $this->imported++;
    }

    public function getErrors() { return $this->errors; }
    public function getImportedCount() { return $this->imported; }
}
