//var totalPrice   = 0,
//values       = [];

var totalPriceG = 0;
var totalPrice2G = 0;
var totalPriceDiscountG = 0;
var cleaningCharge = 0;

jQuery(document).ready(function ($) {
	$("#form_calc").change(function () {
		var totalPrice = 0,
			netAmount = 0,
			values = [];

		$("input[type=checkbox], input[type=radio]").each(function () {
			if ($(this).is(":checked")) {
				values.push($(this).val());
				totalPrice += parseInt($(this).val());
				totalPriceG = totalPrice;
				blackFridayDiscountedAmount = totalPrice * 0.1;
				blackFridayPrice = totalPrice - blackFridayDiscountedAmount;
				// $("#discounted-total-price").text(
				// 	"Discounted price: $" + discounted_total_price.toFixed(2)
				// );
				// discountPrice = parseInt($("#discount-price-e-h").val());
				$("#discount-price-e-h").val(blackFridayPrice);

				netAmount = totalPrice;
				// console.log(totalPriceG, totalPrice, discountPrice, netAmount);
			}
		});

		$("#price span").text(totalPrice);
		$("#black-friday-price span").text(blackFridayPrice);
		$("#black-friday-total").text(blackFridayPrice);
		// $("#gtprice span").text(netAmount);
		$("#gtprice span").text(blackFridayPrice);
	});
});

jQuery(document).ready(function ($) {
	$("#optional-addon-container").change(function () {
		var totalPrice2 = 0,
			values2 = [];

		$("input[type=checkbox]").each(function () {
			if ($(this).is(":checked")) {
				values2.push($(this).val());
				totalPrice2 += parseInt($(this).val());
				totalPrice2G = totalPrice2;
			}
		});

		$("#price2 span").text(totalPrice2);
	});
});
