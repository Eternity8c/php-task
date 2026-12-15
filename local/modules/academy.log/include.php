<?php

use Bitrix\Main\Loader;

Loader::includeModule('iblock');

function academyLogIBlockId(): int
{
    $res = CIBlock::GetList([], ['CODE' => 'LOG', 'CHECK_PERMISSIONS' => 'N']);
    $iblock = $res->Fetch();

    return $iblock ? (int)$iblock['ID'] : 0;
}

function academyLogIblock(int $iblockId): array
{
    $res = CIBlock::GetList([], ['ID' => $iblockId, 'CHECK_PERMISSIONS' => 'N']);
    $iblock = $res->Fetch();

    return $iblock ?: [];
}

function academyLogSectionId(array $iblock): int
{
    $logId = academyLogIBlockId();

    $res = CIBlockSection::GetList(
        ['SORT' => 'ASC'],
        ['IBLOCK_ID' => $logId, 'CODE' => $iblock['CODE'], 'CHECK_PERMISSIONS' => 'N'],
        false,
        ['ID']
    );

    if ($section = $res->Fetch()) {
        return (int)$section['ID'];
    }

    $section = new CIBlockSection();
    $id = $section->Add([
        'IBLOCK_ID' => $logId,
        'NAME' => $iblock['NAME'],
        'CODE' => $iblock['CODE'],
    ]);

    return (int)$id;
}

function academyLogSectionPath(int $sectionId): array
{
    if ($sectionId <= 0) {
        return [];
    }

    $res = CIBlockSection::GetList(
        [],
        ['ID' => $sectionId, 'CHECK_PERMISSIONS' => 'N'],
        false,
        ['ID', 'NAME', 'IBLOCK_SECTION_ID']
    );
    $section = $res->Fetch();

    if (!$section) {
        return [];
    }
    return array_merge(
        academyLogSectionPath((int)$section['IBLOCK_SECTION_ID']),
        [$section['NAME']]
    );
}

function academyLogSave(array $arFields, string $action): void
{
    $logId = academyLogIBlockId();
    if ($logId === 0) {
        return;
    }

    $iblockId = (int)$arFields['IBLOCK_ID'];
    if ($iblockId == $logId) {
        return;
    }

    $iblock = academyLogIblock($iblockId);
    $res = CIBlockElement::GetByID((int)$arFields['ID']);
    $element = $res->Fetch();

    if (!$iblock || !$element) {
        return;
    }

    $names = array_merge(
        [$iblock['NAME']],
        academyLogSectionPath((int)$element['IBLOCK_SECTION_ID']),
        [$element['NAME']]
    );

    $fields = [
        'IBLOCK_ID' => $logId,
        'IBLOCK_SECTION_ID' => academyLogSectionId($iblock),
        'NAME' => (string)$arFields['ID'],
        'ACTIVE_FROM' => $action === 'ADD' ? $element['DATE_CREATE'] : $element['TIMESTAMP_X'],
        'PREVIEW_TEXT' => implode(' -> ', $names),
    ];

    $resLog = CIBlockElement::GetList(
        [],
        ['IBLOCK_ID' => $logId, 'NAME' => (string)$arFields['ID'], 'CHECK_PERMISSIONS' => 'N'],
        false,
        false,
        ['ID']
    );
    $exist = $resLog->Fetch();

    $el = new CIBlockElement();
    if ($exist) {
        $el->Update($exist['ID'], $fields);
    } else {
        $el->Add($fields);
    }
}

function academyLogOnAdd(array $arFields): void
{
    academyLogSave($arFields, 'ADD');
}

function academyLogOnUpdate(array $arFields): void
{
    academyLogSave($arFields, 'UPDATE');
}

function academyLogAgent(): string
{
    $logId = academyLogIBlockId();
    if ($logId > 0) {
        $res = CIBlockElement::GetList(
            ['ACTIVE_FROM' => 'DESC', 'ID' => 'DESC'],
            ['IBLOCK_ID' => $logId, 'CHECK_PERMISSIONS' => 'N'],
            false,
            false,
            ['ID']
        );

        $ids = [];
        while ($row = $res->Fetch()) {
            $ids[] = (int)$row['ID'];
        }

        foreach (array_slice($ids, 10) as $id) {
            CIBlockElement::Delete($id);
        }
    }

    return 'academyLogAgent();';
}
