<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

class CAcademyIblockElementsComponent extends CBitrixComponent
{

    private $errors = [];

    private $filter = [];
    private const ALLOWED_FIELDS = [
        'ID',
        'NAME',
        'CODE',
        'XML_ID',
        'SORT',
        'ACTIVE',
        'ACTIVE_FROM',
        'ACTIVE_TO',
        'DATE_CREATE',
        'TIMESTAMP_X',
        'PREVIEW_TEXT',
        'DETAIL_TEXT',
        'TAGS',
        'SHOW_COUNTER',
        'IBLOCK_SECTION_ID',
        'SECTION_ID',
    ];

    public function executeComponent()
    {

        $this->validateParams();
        $this->prepareFilter();

        if ($this->errors) {
            $this->showErrors();
            return;
        }

        if ($this->arParams['IBLOCK_ID'] > 0) {
            $iblockIds = [(int)$this->arParams['IBLOCK_ID']];
        } else {
            $iblockIds = $this->getIblockIds();
        }

        if (!$iblockIds) {
            $this->errors[] = 'Не найден инфоблок типа ' . $this->arParams['IBLOCK_TYPE'];
            $this->showErrors();
            return;
        }

        $this->arResult['ITEMS'] = $this->getItems($iblockIds);

        $this->includeComponentTemplate();
    }

    private function getItems(array $iblockIds): array
    {
        $grouped = [];

        $filter = array_merge(
            ['ACTIVE' => 'Y', 'IBLOCK_ID' => $iblockIds],
            $this->filter
        );
        $filter['IBLOCK_ID'] = $iblockIds;

        $res = CIBlockElement::GetList(
            ['SORT' => 'ASC'],
            $filter,
            false,
            false,
            ['ID', 'IBLOCK_ID', 'NAME', 'SORT', 'ACTIVE_FROM'],
        );

        while ($item = $res->GetNext()) {
            $grouped[$item['IBLOCK_ID']][] = $item;
        }

        ksort($grouped);

        return $grouped;
    }

    private function getIblockIds(): array
    {
        $ids = [];

        $res = CIBlock::GetList(
            ['SORT' => 'ASC'],
            ['TYPE' => $this->arParams['IBLOCK_TYPE'], 'ACTIVE' => 'Y']
        );

        while ($iblock = $res->Fetch()) {
            $ids[] = (int)$iblock['ID'];
        }

        return $ids;
    }

    public function onPrepareComponentParams($arParams)
    {
        $arParams['IBLOCK_TYPE'] = trim((string)($arParams['IBLOCK_TYPE'] ?? ''));
        $arParams['IBLOCK_ID'] = (int)($arParams['IBLOCK_ID'] ?? 0);
        $arParams['FILTER'] = is_array($arParams['FILTER'] ?? null) ? $arParams['FILTER'] : [];

        return $arParams;
    }

    private function validateParams(): void
    {
        if ($this->arParams['IBLOCK_ID'] > 0) {
            $iblock =
                CIBlock::GetArrayByID($this->arParams['IBLOCK_ID']);

            if (!$iblock) {
                $this->errors[] = 'Инфоблок с ID=' . $this->arParams['IBLOCK_ID'] . ' не найден';
            } elseif ($iblock['ACTIVE'] !== 'Y') {
                $this->errors[] = 'Инфоблок с ID=' . $this->arParams['IBLOCK_ID'] . ' неактивен';
            }
        } elseif ($this->arParams['IBLOCK_TYPE'] === '') {
            $this->errors[] = 'Не задан ни IBLOCK_TYPE, ни IBLOCK_ID';
        } elseif (!CIBlockType::GetByID($this->arParams['IBLOCK_TYPE'])->Fetch()) {
            $this->errors[] = 'Тип инфоблока «' . $this->arParams['IBLOCK_TYPE'] . '» не существует';
        }
    }

    private function showErrors(): void
    {
        foreach ($this->errors as $error) {
            ShowError(htmlspecialcharsbx($error));
        }
    }

    private function prepareFilter(): void
    {
        foreach ($this->arParams['FILTER'] as $key => $value) {
            if (!$this->isAllowedField($key)) {
                $this->errors[] = 'Поле фильтра «' . $key . '» не поддерживается';
                continue;
            }
            $this->filter[$key] = $value;
        }
    }

    private function isAllowedField(string $field): bool
    {
        return in_array($field, self::ALLOWED_FIELDS, true)
            || strpos($field, 'PROPERTY_') === 0;
    }
}
