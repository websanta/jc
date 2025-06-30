jQuery(function ($) {

    // Range price slider - ползунок фильтра товаров по цене на странице магазина
    if ($('.wayup_sortby').length) {
        $(function () {
            var minprice = $('.wayup_sortby').data('minprice');
            var maxprice = $('.wayup_sortby').data('maxprice');
            var step = 1;
            $("#slider-range").slider({
                range: true,
                min: 0,
                max: maxprice,
                values: [minprice, maxprice],
                step: step,
                slide: function (event, ui) {
                    $("#priceMin").val(ui.values[0]);
                    $("#priceMax").val(ui.values[1]);
                }
            });
            $("#priceMin").val($("#slider-range").slider("values", 0));
            $("#priceMax").val($("#slider-range").slider("values", 1));
        });
    }

    function updateFilters() {
        // Получаем текущие значения фильтров
        const category = getCats();
        const minPrice = document.getElementById('priceMin').value;
        const maxPrice = document.getElementById('priceMax').value;
        const paged = 1; // Сбрасываем на первую страницу

        // Создаем объект URL
        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);

        // Обновляем параметры
        if (category && category.length > 0) {
            params.set('category', category); // Добавляем категорию, только если она не пуста
        } else {
            params.delete('category'); // Удаляем параметр категории, если он пустой
        }
        params.set('min_price', minPrice);
        params.set('max_price', maxPrice);
        params.set('paged', paged);

        // Удаляем параметры с пустыми значениями
        ['category', 'min_price', 'max_price'].forEach(param => {
            if (!params.get(param)) params.delete(param);
        });

        // Обновляем URL без перезагрузки страницы
        history.pushState({}, '', `?${params.toString()}`);

        // Запускаем AJAX-запрос с новыми параметрами
        wayup_get_posts();
    }

    window.addEventListener('popstate', function () {
        // При нажатии кнопок Назад/Вперед загружаем данные из URL
        wayup_get_posts();
    });

    function getCats() {
        var cats = [];

        $(".wayup_filter_check input:checked").each(function () {
            var val = $(this).val();
            cats.push(val);
        });

        return cats; //Return all of the selected categories in an array
    }

    $(document).ready(function () {
        updateFilters();
    });

    // Срабатывание фильтра по цене
    $('#slider-range-wrapper').mouseup(function () {
        updateFilters();
    });

    $('#priceMin, #priceMax').on('change input', function () {
        // Задержка для дебаунса (чтобы не спамить AJAX при каждом нажатии клавиши)
        clearTimeout($(this).data('timer'));
        $(this).data('timer', setTimeout(function () {
            updateFilters();
        }, 700));
    });

    // Срабатывание фильтра по категориям
    $(".wayup_filter_check input").on('change', function () {
        updateFilters();
    });

    // Работа пагинации
    $(document).on("click", ".page-numbers", function (e) {
        e.preventDefault();

        // Получаем номер страницы из ссылки
        var url = new URL(this.href);
        var paged = url.searchParams.get('paged') || 1;

        wayup_get_posts(paged);
    });

    function wayup_get_posts(paged) {
        const url = new URL(window.location.href);
        const params = url.searchParams;
        var ajax_url = wayup_settings.ajax_url; //Get ajax url (added through wp_localize_script)

        if (paged == null) {
            params.set('paged', 1);
        } else {
            params.set('paged', paged);
        }

        $.ajax({
            type: 'GET',
            url: ajax_url,
            data: {
                action: 'wayup_filter',
                // category: getCats,
                // min: getPricesMin,
                // max: getPriceMax,
                // paged: paged_value
                category: params.get('category') || '',
                min_price: params.get('min_price') || 0,
                max_price: params.get('max_price') || 10000,
                paged: paged
            },
            beforeSend: function () {
                $('#products').html('ждите');
            },
            success: function (data) {
                //Hide loader here
                $('#products').html(data);
                // Обновляем URL в адресной строке
                if (url !== undefined) {
                    history.pushState(null, null, url.href);
                }
            },
            error: function () {
                //If an ajax error has occured, do something here...
                $("#products").html('<p>There has been an error</p>');
            }
        });
    }
});