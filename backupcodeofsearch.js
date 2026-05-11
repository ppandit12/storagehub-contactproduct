jQuery(document).ready(function($){

    const $input = $('.search-input');
    const $results = $('.search-results');
    const $category = $('.category-select');
    const $loader = $('.search-loader');

    let ajaxRequest = null;

    function renderResults(items){

        $results.empty();

        if(items.length === 0){

            $results.html('<div class="no-result">No product found</div>');
            $results.show();
            return;

        }

        items.forEach(item => {

            $results.append(`
                <div class="search-item" data-link="${item.link}">
                    <div class="search-item-img">${item.image}</div>
                    <div class="search-item-title">${item.title}</div>
                </div>
            `);

        });

        $results.show();

    }


    $input.on('keyup', function(){

        let term = $(this).val();
        let cat_id = $category.val();

        if(term.length < 2){

            $results.hide();
            return;

        }

        if(ajaxRequest){

            ajaxRequest.abort();

        }

        $loader.show();

        ajaxRequest = $.ajax({

            url: searchAjax.ajax_url,

            type: 'POST',

            data: {

                action: 'live_product_search',

                term: term,

                cat_id: cat_id

            },

            success: function(response){

                $loader.hide();

                renderResults(response);

            }

        });

    });



    $(document).on('click', '.search-item', function(){

        window.location.href = $(this).data('link');

    });



    $(document).on('click', function(e){

        if(
            !$(e.target).closest('.search-bar').length &&
            !$(e.target).closest('.search-results').length
        ){

            $results.hide();

        }

    });



});
