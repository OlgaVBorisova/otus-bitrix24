<?
use Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetTitle("ДЗ #1: Создание и настройка проекта в VScode");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');


?>
<h1 class="mb-3"><? $APPLICATION->ShowTitle() ?></h1>

<h4 class="mb-3">Пояснительная записка</h4>
<ol>
    <li class="mb-2">
        <strong>Учебный портал.</strong> Развернула коробочную версию Битрикс24
        на хостинге Timeweb и проверила вход в административную часть портала.
    </li>
    <li class="mb-2">
        <strong>Среда разработки.</strong> Открыла проект Otus в Visual Studio Code,
        настроила редактор для работы с PHP и установила расширения.
        Дополнительно установила Composer и проверила его работу в командной строке.
    </li>
    <li class="mb-2">
        <strong>Репозиторий.</strong> Создала локальный Git-репозиторий,
        настроила <code>.gitignore</code>, чтобы исключить ядро Битрикс24,
        загруженные файлы и конфиденциальные настройки.
        Отправила первый коммит в
        <a href="https://github.com/OlgaVBorisova/otus-bitrix24">репозиторий на GitHub</a>.
    </li>
</ol>
<hr>




<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>