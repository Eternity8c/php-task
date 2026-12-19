<?php

namespace Academy\CProp;

class Property
{
    private const FIELD_TYPES = [
        'string'  => 'Строка',
        'text'    => 'Текст',
        'html'    => 'HTML/Визуальный редактор',
    ];

    public static function getUserTypeDescription(): array
    {
        return [
            'PROPERTY_TYPE'        => 'S',
            'USER_TYPE'            => 'ACADEMY_CPROP',
            'DESCRIPTION'          => 'Комплексное свойство',
            'GetSettingsHTML'      => [__CLASS__, 'getSettingsHTML'],
            'PrepareSettings'      => [__CLASS__, 'prepareSettings'],
            'GetPropertyFieldHtml' => [__CLASS__, 'getPropertyFieldHtml'],
            'ConvertToDB'          => [__CLASS__, 'convertToDB'],
            'ConvertFromDB'        => [__CLASS__, 'convertFromDB'],
            'GetLength'            => [__CLASS__, 'getLength'],
            'GetPublicViewHTML'    => [__CLASS__, 'getPublicViewHTML'],
        ];
    }

    public static function getSettingsHTML($arProperty, $strHTMLControlName, &$arPropertyFields)
    {
        $arPropertyFields = [
            'USER_TYPE_SETTINGS_TITLE' => 'Список полей',
            'HIDE' => [
                'ROW_COUNT',
                'COL_COUNT',
                'DEFAULT_VALUE',
                'SEARCHABLE',
                'SMART_FILTER',
                'WITH_DESCRIPTION',
                'FILTRABLE',
                'MULTIPLE_CNT',
                'IS_REQUIRED',
            ],
            'SET' => [
                'MULTIPLE_CNT' => 1,
                'SMART_FILTER' => 'N',
                'FILTRABLE'    => 'N',
            ],
        ];

        $name = (string)$strHTMLControlName['NAME'];
        $settings = self::normalizeSettings($arProperty['USER_TYPE_SETTINGS'] ?? []);

        self::showCssForSetting();
        self::showJsForSetting($name);

        $result = '<tr><td colspan="2" align="center">
            <table id="many-fields-table" class="many-fields-table internal">
                <tr valign="top" class="heading mf-setting-title">
                    <td>XML_ID</td>
                    <td>Название</td>
                    <td>Сорт.</td>
                    <td>Тип</td>
                </tr>';

        foreach ($settings as $code => $item) {
            $result .= self::showSettingRow((string)$code, $item, $name);
        }

        $result .= self::showSettingRow('', ['TITLE' => '', 'SORT' => 500, 'TYPE' => 'string'], '');

        $result .= '</table>
            <div style="text-align:center; margin-top:10px;">
                <input type="button" value="Добавить" onclick="addNewRows()">
            </div>
        </td></tr>';

        return $result;
    }

    public static function prepareSettings($arProperty): array
    {
        return self::normalizeSettings($arProperty['USER_TYPE_SETTINGS'] ?? []);
    }

    public static function getPropertyFieldHtml($arProperty, $value, $strHTMLControlName): string
    {
        $settings = self::normalizeSettings($arProperty['USER_TYPE_SETTINGS'] ?? []);

        if (!$settings) {
            return '<span>Не заполнен список полей в настройках свойства</span>';
        }

        $values = is_array($value['VALUE'] ?? null) ? $value['VALUE'] : [];

        self::showCss();

        $result = '<table class="cp-fields">';

        foreach ($settings as $code => $item) {
            if ($item['TYPE'] === 'text') {
                $result .= self::showTextarea((string)$code, $item['TITLE'], $values, $strHTMLControlName);
            } elseif ($item['TYPE'] === 'html') {
                $result .= self::showHtml((string)$code, $item['TITLE'], $values, $strHTMLControlName);
            } else {
                $result .= self::showString((string)$code, $item['TITLE'], $values, $strHTMLControlName);
            }
        }

        $result .= '</table>';

        return $result;
    }

    public static function convertToDB($arProperty, $value): array
    {
        $data = is_array($value['VALUE'] ?? null) ? $value['VALUE'] : [];

        foreach ($data as $key => $item) {
            if (!is_string($key) || !str_starts_with($key, '__token_')) {
                continue;
            }

            $code = substr($key, strlen('__token_'));
            $editorName = 'cp_editor_' . $item;

            if (isset($_POST[$editorName])) {
                $data[$code] = (string)$_POST[$editorName];
            }

            unset($data[$key]);
        }

        $isEmpty = true;
        foreach ($data as $item) {
            if (trim((string)$item) !== '') {
                $isEmpty = false;
                break;
            }
        }

        if ($isEmpty) {
            return ['VALUE' => '', 'DESCRIPTION' => ''];
        }

        return ['VALUE' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'DESCRIPTION' => ''];
    }

    public static function convertFromDB($arProperty, $value): array
    {
        $result = ['VALUE' => []];

        if (!empty($value['VALUE']) && is_string($value['VALUE'])) {
            $decoded = json_decode($value['VALUE'], true);
            if (is_array($decoded)) {
                $result['VALUE'] = $decoded;
            }
        }

        return $result;
    }

    public static function getLength($arProperty, $value): int
    {
        $data = is_array($value['VALUE'] ?? null) ? $value['VALUE'] : [];
        $length = 0;

        foreach ($data as $item) {
            if (is_string($item)) {
                $length += mb_strlen($item);
            }
        }

        return $length;
    }

    public static function getPublicViewHTML($arProperty, $value, $strHTMLControlName): string
    {
        $settings = self::normalizeSettings($arProperty['USER_TYPE_SETTINGS'] ?? []);
        $data = $value['VALUE'] ?? [];

        if (!is_array($data)) {
            $data = self::convertFromDB($arProperty, ['VALUE' => $data])['VALUE'];
        }

        $result = '';

        foreach ($settings as $code => $item) {
            $v = (string)($data[$code] ?? '');
            if (trim($v) === '') {
                continue;
            }

            $html = $item['TYPE'] === 'html' ? $v : nl2br(htmlspecialcharsbx($v));
            $result .= '<div class="cp-view"><b>' . htmlspecialcharsbx($item['TITLE']) . ':</b> ' . $html . '</div>';
        }

        return $result;
    }

    private static function showSettingRow(string $code, array $item, string $name): string
    {
        $titleInput = 'class="inp-title" size="35"';
        $sortInput  = 'class="inp-sort" size="5"';
        $typeSelect = 'class="inp-type"';

        if ($code !== '') {
            $titleInput .= ' name="' . $name . '[' . $code . '_TITLE]"';
            $sortInput  .= ' name="' . $name . '[' . $code . '_SORT]"';
            $typeSelect .= ' name="' . $name . '[' . $code . '_TYPE]"';
        }

        return '<tr valign="top">
            <td><input type="text" class="inp-code" size="20" value="' . htmlspecialcharsbx($code) . '"></td>
            <td><input type="text" ' . $titleInput . ' value="' . htmlspecialcharsbx((string)$item['TITLE']) . '"></td>
            <td><input type="text" ' . $sortInput . ' value="' . (int)$item['SORT'] . '"></td>
            <td><select ' . $typeSelect . '>' . self::getOptionList((string)$item['TYPE']) . '</select></td>
        </tr>';
    }

    private static function normalizeSettings($raw): array
    {
        if (!is_array($raw)) {
            return [];
        }

        $result = [];

        foreach ($raw as $key => $value) {
            if (is_array($value)) {
                $code = (string)$key;
                if ($code === '') {
                    continue;
                }
                $result[$code] = [
                    'TITLE' => (string)($value['TITLE'] ?? $code),
                    'SORT'  => (int)($value['SORT'] ?? 500),
                    'TYPE'  => self::normalizeType((string)($value['TYPE'] ?? 'string')),
                ];
                continue;
            }

            if (!is_string($key)) {
                continue;
            }

            $suffix = null;
            foreach (['_TITLE', '_SORT', '_TYPE'] as $variant) {
                if (str_ends_with($key, $variant)) {
                    $suffix = $variant;
                    break;
                }
            }
            if ($suffix === null) {
                continue;
            }

            $code = substr($key, 0, -strlen($suffix));
            if ($code === '') {
                continue;
            }

            $result[$code] ??= ['TITLE' => $code, 'SORT' => 500, 'TYPE' => 'string'];
            $field = substr($suffix, 1);

            if ($field === 'SORT') {
                $result[$code]['SORT'] = (int)$value;
            } elseif ($field === 'TYPE') {
                $result[$code]['TYPE'] = self::normalizeType((string)$value);
            } else {
                $result[$code]['TITLE'] = (string)$value;
            }
        }

        foreach ($result as $code => $item) {
            if (trim((string)$code) === '') {
                unset($result[$code]);
            } elseif ($item['TITLE'] === '') {
                $result[$code]['TITLE'] = (string)$code;
            }
        }

        uasort($result, static function (array $a, array $b): int {
            return $a['SORT'] <=> $b['SORT'];
        });

        return $result;
    }

    private static function normalizeType(string $type): string
    {
        return array_key_exists($type, self::FIELD_TYPES) ? $type : 'string';
    }

    private static function getOptionList(string $selected = 'string'): string
    {
        $result = '';

        foreach (self::FIELD_TYPES as $code => $name) {
            $isSelected = $code === $selected ? ' selected' : '';
            $result .= '<option value="' . $code . '"' . $isSelected . '>' . $name . '</option>';
        }

        return $result;
    }

    private static function showJsForSetting(string $inputName): void
    {
        $file = dirname(__DIR__) . '/js/settings.js';

        if (!is_file($file)) {
            return;
        }

        $js = (string)file_get_contents($file);

        echo '<script>' . str_replace(
            ['__OPTIONS__', '__PREFIX__'],
            [self::getOptionList(), $inputName],
            $js
        ) . '</script>';
    }

    private static function showCssForSetting(): void
    {
        static $shown = false;
        if ($shown) {
            return;
        }
        $shown = true;

        echo '<style>
            .many-fields-table {margin: 0 auto;}
            .mf-setting-title td {text-align: center!important; border-bottom: unset!important;}
            .many-fields-table td {text-align: center; vertical-align: middle;}
            .inp-sort {text-align: center;}
            .inp-type {min-width: 170px;}
        </style>';
    }

    private static function showString(string $code, string $title, array $values, array $strHTMLControlName): string
    {
        $v = htmlspecialcharsbx((string)($values[$code] ?? ''));

        return '<tr>
                    <td class="cp-label">' . htmlspecialcharsbx($title) . ':</td>
                    <td><input type="text" name="' . $strHTMLControlName['VALUE'] . '[' . $code . ']" value="' . $v . '"></td>
                </tr>';
    }

    private static function showTextarea(string $code, string $title, array $values, array $strHTMLControlName): string
    {
        $v = htmlspecialcharsbx((string)($values[$code] ?? ''));

        return '<tr>
                    <td class="cp-label">' . htmlspecialcharsbx($title) . ':</td>
                    <td><textarea rows="8" name="' . $strHTMLControlName['VALUE'] . '[' . $code . ']">' . $v . '</textarea></td>
                </tr>';
    }

    private static function showHtml(string $code, string $title, array $values, array $strHTMLControlName): string
    {
        $value = (string)($values[$code] ?? '');

        if (!\Bitrix\Main\Loader::includeModule('fileman')) {
            return '<tr>
                        <td class="cp-label">' . htmlspecialcharsbx($title) . ':</td>
                        <td><textarea rows="8" name="' . $strHTMLControlName['VALUE'] . '[' . $code . ']">'
                . htmlspecialcharsbx($value) . '</textarea></td>
                    </tr>';
        }

        $token = uniqid('cp');
        $editorName = 'cp_editor_' . $token;

        ob_start();
        \CFileMan::AddHTMLEditorFrame(
            $editorName,
            $value,
            $editorName . '_TYPE',
            $value !== '' ? 'html' : 'text',
            ['height' => 350]
        );
        $editorHtml = ob_get_clean();

        return '<tr>
                    <td class="cp-label">' . htmlspecialcharsbx($title) . ':</td>
                    <td>
                        <input type="hidden" name="' . $strHTMLControlName['VALUE'] . '[__token_' . $code . ']" value="' . $token . '">
                        ' . $editorHtml . '
                    </td>
                </tr>';
    }

    private static function showCss(): void
    {
        static $shown = false;
        if ($shown) {
            return;
        }
        $shown = true;

        echo '<style>
            .cp-fields {width: 100%; margin-bottom: 10px;}
            .cp-fields td {padding: 3px 0;}
            .cp-fields td.cp-label {width: 220px; text-align: right; padding-right: 8px; color: #616060; vertical-align: top;}
            .cp-fields input[type="text"] {width: 350px;}
            .cp-fields textarea {width: 100%; min-width: 350px; max-width: 700px; color: #000;}
        </style>';
    }
}
