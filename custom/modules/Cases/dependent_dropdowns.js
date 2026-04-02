$(document).ready(function() {
    // 1. Jab Country change ho
    $('#country_c').change(function() {
        var country = $(this).val();
        filterDropdown('#state_c', country); // State filter karo
        $('#state_c').val('').trigger('change'); // City reset karne ke liye trigger
    });

    // 2. Jab State change ho
    $('#state_c').change(function() {
        var stateFullKey = $(this).val(); 
        // Agar key 'INDIA_Maharashtra' hai, toh humein 'Maharashtra' chahiye city filter ke liye
        var stateName = stateFullKey.split('_')[1] || stateFullKey; 
        filterDropdown('#city_c', stateName);
    });

    function filterDropdown(selector, parentKey) {
        $(selector + ' option').each(function() {
            var val = $(this).val();
            // Khali option ya sahi prefix waale options dikhao
            if (val == "" || val.indexOf(parentKey + "_") == 0) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }
});