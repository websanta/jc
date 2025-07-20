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
        ['category', 'min_price', 'max_price', 'rating'].forEach(param => {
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
        // Формируем новый URL с параметрами
        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);

        // Обновляем параметры GET-запроса
        params.set('orderby', 'popularity');
        params.delete('category');
        params.delete('rating');
        params.set('paged', 1);
        // Refresh title of chosen sorting option in frontend
        $('.sort-menu span a').text('по популярности');

        // Обновляем URL без перезагрузки страницы
        history.pushState({}, '', `?${params.toString()}`);

        updateFilters();
    });

    // Сортировка товаров на странице магазина
    $('.sort-menu li').on('click', function () {
        // Создаем объект URL
        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);

        params.set('orderby', $(this).find('a').attr('data-value'));

        // Refresh title of chosen sorting option in frontend
        $('.sort-menu span a').text($(this).find('a').text());

        // Обновляем URL без перезагрузки страницы
        history.pushState({}, '', `?${params.toString()}`);

        // Запускаем AJAX-запрос с новыми параметрами
        wayup_get_posts();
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

    // Срабатывание фильтра по рейтингу
    $('.shop .rating a').on('click', function (e) {
        e.preventDefault();

        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);
        var link_url = new URL(this.href);
        var rating = link_url.searchParams.get('rating_filter') || '';

        params.set('rating', rating);

        // Highlight the selected rating
        $('.shop .rating a').removeClass('active');
        $(this).addClass('active');

        // Обновляем URL без перезагрузки страницы
        history.pushState({}, '', `?${params.toString()}`);

        // Запускаем AJAX-запрос с новыми параметрами
        updateFilters();
    });

    // Кнопка "Сбросить фильтры"
    $("#reset-filters").on('click', function (e) {
        e.preventDefault();

        var ajax_url = wayup_settings.ajax_url;

        // Запрос к серверу для получения мин/макс цен
        fetch(ajax_url, {
            method: 'POST',
            url: ajax_url,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'wayup_get_price_range',
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const min = data.data.min;
                    const max = data.data.max;

                    // Сбрасываем поля ввода цены
                    document.getElementById('priceMin').value = min;
                    document.getElementById('priceMax').value = max;

                    // Сбрасываем слайдер
                    $("#slider-range").slider({
                        min: 0,
                        max: max,
                        values: [min, max]
                    });

                    // Сбрасываем выбор категории
                    const checkboxes = document.querySelectorAll('.wayup_filter_check input[type="checkbox"]');
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = false;
                    });

                    // Формируем новый URL с параметрами
                    const url = new URL(window.location.href);
                    const params = new URLSearchParams(url.search);

                    // Обновляем параметры GET-запроса
                    params.set('orderby', 'popularity');
                    params.set('min_price', min);
                    params.set('max_price', max);
                    params.delete('category');
                    params.delete('rating');
                    params.set('paged', 1);

                    // Удаляем параметры с пустыми значениями
                    ['category', 'min_price', 'max_price', 'rating'].forEach(param => {
                        if (!params.get(param)) params.delete(param);
                    });

                    // Refresh title of chosen sorting option in frontend
                    $('.sort-menu span a').text('по популярности');

                    // Dehighlight the rating filter
                    $('.shop .rating a').removeClass('active');

                    // Обновляем URL без перезагрузки страницы
                    history.pushState({}, '', `?${params.toString()}`);

                    // Запускаем AJAX-запрос со сброшенными параметрами
                    wayup_get_posts();
                }
            });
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
        var ajax_url = wayup_settings.ajax_url;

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
                orderby: params.get('orderby') || 'popularity',
                category: params.get('category') || '',
                rating: params.get('rating') || '',
                min_price: params.get('min_price') || 0,
                max_price: params.get('max_price') || 10000,
                paged: paged
            },
            beforeSend: function () {
                $('#products').html('ждите');
            },
            success: function (response) {
                $('#products').html(response.data.products);
                $('#wayup_market_pagination').html(response.data.pagination);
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