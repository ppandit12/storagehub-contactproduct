jQuery(document).ready(function($){

    const $input = $('.search-input');
    const $category = $('.category-select');
    const $loader = $('.search-loader');

    let ajaxRequest = null;
    let selectedIndex = -1;
    let isNavigating = false; // Flag to prevent dropdown from closing during keyboard navigation

    $('<style>')
        .html(`
            .search-item.selected {
                background-color: rgba(255, 255, 255, 0.15) !important;
                border-left: 3px solid #E60000;
            }
        `)
        .appendTo('head');

    // Get the results container closest to the active input
    function getActiveResults($activeInput) {
        return $activeInput.closest('.search-bar, .mobile-search-wrapper').find('.search-results');
    }

    function renderResults($resultsContainer, items){

        $resultsContainer.empty();
        selectedIndex = -1;

        if(items.length === 0){

            $resultsContainer.html('<div class="no-result">No product found</div>');
            $resultsContainer.show();
            return;

        }

        items.forEach(item => {

            $resultsContainer.append(`
                <div class="search-item" data-link="${item.link}">
                    <div class="search-item-img">${item.image}</div>
                    <div class="search-item-title">${item.title}</div>
                </div>
            `);

        });

        $resultsContainer.show();

    }


    // Prevent 'input' event from firing on arrow keys (some browsers trigger it)
    $input.on('input', function(e){

        // If we are navigating with arrow keys, don't re-trigger search
        if(isNavigating){
            return;
        }

    });


    $input.on('keyup', function(e){

        // Ignore arrow keys and Enter — they are handled in keydown
        if(e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === 'Enter' ||
           e.keyCode === 38 || e.keyCode === 40 || e.keyCode === 13){
            return;
        }

        // Reset navigation flag when typing normal keys
        isNavigating = false;

        let term = $(this).val();
        let cat_id = $(this).closest('.search-bar, .mobile-search-section').find('.category-select').val();
        let $activeResults = getActiveResults($(this));

        if(term.length < 2){

            $activeResults.hide();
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

                renderResults($activeResults, response);

            }

        });

    });


    $input.on('keydown', function(e){

        var $activeResults = getActiveResults($(this));
        var $items = $activeResults.find('.search-item');

        if(e.key === 'ArrowDown' || e.keyCode === 40 ||
           e.key === 'ArrowUp' || e.keyCode === 38){

            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            // Set navigating flag so other handlers don't interfere
            isNavigating = true;

            // If no items exist, do nothing
            if($items.length === 0){
                return;
            }

            // Ensure the results container stays visible
            $activeResults.show();

            if(e.key === 'ArrowDown' || e.keyCode === 40){

                selectedIndex++;

                if(selectedIndex >= $items.length){
                    selectedIndex = 0;
                }

            } else {

                selectedIndex--;

                if(selectedIndex < 0){
                    selectedIndex = $items.length - 1;
                }

            }

            updateSelection($items);

            // Keep focus on the input so the user can continue typing
            $(this).focus();

            return false;

        } else if(e.key === 'Enter' || e.keyCode === 13){

            if(selectedIndex >= 0 && $items.length > 0){

                e.preventDefault();
                e.stopPropagation();

                var $selectedItem = $items.eq(selectedIndex);

                window.location.href = $selectedItem.data('link');

            }

        } else {
            // Any other key resets the navigation flag
            isNavigating = false;
        }

    });


    // Prevent blur from hiding dropdown during keyboard navigation
    $input.on('blur', function(e){

        if(isNavigating){
            e.preventDefault();
            var self = this;
            // Re-focus the input after a tiny delay
            setTimeout(function(){
                $(self).focus();
            }, 10);
            return;
        }

    });


    $(document).on('mouseenter', '.search-item', function(){

        var $container = $(this).closest('.search-results');
        var $items = $container.find('.search-item');

        selectedIndex = $items.index(this);

        updateSelection($items);

    });

    $(document).on('mouseleave', '.search-results', function(){

        var $items = $(this).find('.search-item');

        selectedIndex = -1;
        $items.removeClass('selected');

    });


    function updateSelection($items){

        $items.removeClass('selected');

        if(selectedIndex >= 0 && selectedIndex < $items.length){

            var $selected = $items.eq(selectedIndex);
            $selected.addClass('selected');

            // Update the input value to show the selected item's title
            var selectedTitle = $selected.find('.search-item-title').text().trim();
            // Don't update input value - keep original search term

            // Scroll selected item into view if results are scrollable
            var container = $selected.closest('.search-results')[0];
            if(container){
                var itemTop = $selected[0].offsetTop;
                var itemBottom = itemTop + $selected[0].offsetHeight;
                var scrollTop = container.scrollTop;
                var containerHeight = container.clientHeight;

                if(itemBottom > scrollTop + containerHeight){
                    container.scrollTop = itemBottom - containerHeight;
                } else if(itemTop < scrollTop){
                    container.scrollTop = itemTop;
                }
            }

        }

    }



    $(document).on('click', '.search-item', function(){

        window.location.href = $(this).data('link');

    });



    $(document).on('click', function(e){

        // Don't close if we're in the middle of keyboard navigation
        if(isNavigating){
            return;
        }

        if(
            !$(e.target).closest('.search-bar').length &&
            !$(e.target).closest('.search-results').length &&
            !$(e.target).closest('.mobile-search-section').length
        ){

            $('.search-results').hide();
            selectedIndex = -1;

        }

    });


    // Also handle Escape key to close the dropdown
    $input.on('keydown', function(e){

        if(e.key === 'Escape' || e.keyCode === 27){
            var $activeResults = getActiveResults($(this));
            $activeResults.hide();
            selectedIndex = -1;
            isNavigating = false;
        }

    });


});
