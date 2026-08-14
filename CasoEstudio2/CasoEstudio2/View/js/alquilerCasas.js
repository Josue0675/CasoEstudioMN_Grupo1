$(function () {
    function formatoColon(precio) {
        const numero = Number(precio);
        if (Number.isNaN(numero)) {
            return "";
        }
        return "₡" + numero.toLocaleString("es-CR", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    $("#idCasa").on("change", function () {
        const precio = $(this).find("option:selected").data("precio");
        $("#precioCasa").val(precio ? formatoColon(precio) : "");
    });

    $("#formAlquiler").validate({
        rules: {
            idCasa: {
                required: true
            },
            usuarioAlquiler: {
                required: true,
                maxlength: 30
            }
        },
        messages: {
            idCasa: {
                required: "Debe seleccionar una casa disponible."
            },
            usuarioAlquiler: {
                required: "Debe indicar el usuario que realiza el alquiler.",
                maxlength: "El usuario de alquiler no puede superar 30 caracteres."
            }
        },
        errorElement: "div",
        errorPlacement: function (error, element) {
            error.addClass("invalid-feedback");
            element.closest(".mb-3").append(error);
        },
        highlight: function (element) {
            $(element).addClass("is-invalid").removeClass("is-valid");
        },
        unhighlight: function (element) {
            $(element).addClass("is-valid").removeClass("is-invalid");
        }
    });
});
