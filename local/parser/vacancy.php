<?php

use Bitrix\Main\Loader;

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
if (!$USER->IsAdmin()) {
    LocalRedirect('/');
}

Loader::includeModule('iblock');

function normalize(string $value): string
{
    $value = html_entity_decode($value, ENT_QUOTES, 'UTF-8');
    $value = str_replace("\xC2\xA0", ' ', $value);
    $value = preg_replace('/\s+/u', ' ', $value);

    return trim($value);
}

function normalizeKey(string $value): string
{
    return mb_strtolower(normalize($value), 'UTF-8');
}

function enumMap(array $prop): array
{
    $map = [];
    $rs = CIBlockPropertyEnum::GetList(
        ['SORT' => 'ASC', 'VALUE' => 'ASC'],
        ['PROPERTY_ID' => $prop['ID']]
    );

    while ($enum = $rs->Fetch()) {
        $map[normalizeKey($enum['VALUE'])] = (int)$enum['ID'];
    }
    return $map;
}

function enumId(array $prop, string $text): int
{
    $key = normalizeKey($text);
    if ($key === '') {
        return 0;
    }

    $map = enumMap($prop);
    if (isset($map[$key])) {
        return $map[$key];
    }

    $similiar = [];
    foreach ($map as $enumKey => $id) {
        if (str_starts_with($enumKey, $key . ',')) {
            $similiar[] = $id;
        }
    }
    if (count($similiar) === 1) {
        return $similiar[0];
    }

    $enum = new CIBlockPropertyEnum;
    $newId = (int)$enum->Add([
        'PROPERTY_ID' => $prop['ID'],
        'VALUE' => normalize($text),
        'XML_ID' => 'AUTO_' . strtoupper(substr(md5($key), 0, 8)),
        'SORT' => 500,
    ]);

    return $newId;
}

function splitLines(string $row): array
{
    $raw = html_entity_decode($row, ENT_QUOTES, 'UTF-8');
    $raw = str_replace(["\xC2\xA0", "\r\n", "\r"], [' ', "\n", "\n"], $raw);

    if (str_contains($raw, '•')) {
        $parts = explode('•', $raw);
        array_shift($parts);
    } else {
        $parts = explode("\n", $raw);
    }

    $lines = [];
    foreach ($parts as $part) {
        $line = trim(preg_replace('/\s+/u', ' ', $part), " \t;");
        if ($line !== '') {
            $lines[] = $line;
        }
    }
    return $lines;
}

function parseSalary(string $raw): array
{
    $value = normalize($raw);
    $value = preg_replace('/\s*(руб\.?|р\.|до вычета НДФЛ)\s*/iu', ' ', $value);
    $value = normalize($value);

    if ($value === '' || $value === '-') {
        return ['', ''];
    }
    if (preg_match('/договор/iu', $value)) {
        return ['договорная', ''];
    }
    if (preg_match('/^(от|до)\s*(.+)$/iu', $value, $m)) {
        return [mb_strtoupper($m[1], 'UTF-8'), normalize($m[2])];
    }
    return ['=', $value];
}

$columns = [
    1  => ['OFFICE', 'list'],
    2  => ['LOCATION', 'list'],
    4  => ['REQUIRE', 'lines'],
    5  => ['DUTY', 'lines'],
    6  => ['CONDITIONS', 'lines'],
    8  => ['TYPE', 'list'],
    9  => ['ACTIVITY', 'list'],
    10 => ['SCHEDULE', 'list'],
    11 => ['FIELD', 'list'],
    12 => ['EMAIL', 'string'],
];

$iblock = CIBlock::GetList([], [
    '=CODE' => 'VACANCIES',
    'CHECK_PERMISSIONS' => 'N',
])->Fetch();

if (!$iblock) {
    die('Инфоблок Vacancies не найден');
}
$iblockId = (int)$iblock['ID'];

$props = [];
$rs = CIBlockProperty::GetList([], ['IBLOCK_ID' => $iblockId]);
while ($p = $rs->Fetch()) {
    $props[$p['CODE']] = $p;
}

$handle = fopen(__DIR__ . '/vacancy.csv', 'r');
if (!$handle) {
    die('Не открылся .csv файл');
}

fgetcsv($handle, 0, ',', '"', '');

$element = new CIBlockElement;
$added = 0;
$failed = 0;
$skipped = 0;
$rowNum = 1;

while (($data = fgetcsv($handle, 0, ',', '"', '')) !== false) {
    $rowNum++;
    $name = normalize((string)$data[3]);
    if ($name === '') {
        $skipped++;
        continue;
    }

    $values = [];
    foreach ($columns as $column => [$code, $kind]) {
        $raw = (string)($data[$column] ?? '');

        if ($kind === 'list') {
            $enumId = enumId($props[$code], $raw);
            if ($enumId > 0) {
                $values[$code] = $enumId;
            }
        } else if ($kind === 'lines') {
            $values[$code] = splitLines($raw);
        } else {
            $values[$code] = normalize($raw);
        }
    }

    [$salaryType, $salaryValue] = parseSalary((string)$data[7]);
    if ($salaryType !== '') {
        $values['SALARY_TYPE'] = enumId($props['SALARY_TYPE'], $salaryType);
    }
    if ($salaryValue !== '') {
        $values['SALARY_VALUE'] = $salaryValue;
    }
    $values['DATE'] = ConvertTimeStamp(time(), 'FULL');

    $elementId = $element->Add([
        'IBLOCK_ID' => $iblockId,
        'NAME' => $name,
        'ACTIVE' => 'Y',
        'XML_ID' => 'vacancy_' . (int)$data[0],
        'PROPERTY_VALUES' => $values,
    ]);

    if ($elementId) {
        $added++;
    } else {
        $failed++;
    }
}

fclose($handle);

echo 'Строк: ' . ($rowNum - 1) . ' | добавлено: ' . $added
    . ' | пропущено: ' . $skipped . ' | ошибок: ' . $failed;
