const formatPrice = {
        getFormattedPrice: function (price,format) {
            price = price + ''
            let numberPrice = parseFloat(price);
            switch (format) {
                case 2:
                    if (isNaN(numberPrice)) {
                        return null;
                    }

                    return numberPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                case 3:
                    if (isNaN(numberPrice)) {
                        return null;
                    }

                    let formattedPrice = numberPrice.toLocaleString('pl-PL', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                    return formattedPrice.replace(/\s/g, '.');
                case 4:
                    const correctFormat = /^(\d{1,3})(,\d{3})*$|^\d+$/;
                    if (typeof price === 'string' && correctFormat.test(price)) {
                        return price;
                    }

                    price = price.toString().replace(',', '.').replace(/[^0-9.]/g, '');

                    let number = parseFloat(price);

                    number = Math.round(number);

                    if (number >= 1000) {
                        return number.toLocaleString('pl-PL').replace(/\s/g, ',');
                    } else {
                        return number.toString();
                    }
                default:
                    return parseFloat(price).toFixed(2);
            }
        }

}

mgJsComponentHandler.addDefaultComponent('mg-one-page-formatPrice', formatPrice);