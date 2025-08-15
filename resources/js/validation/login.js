import './showOptionalField';
import { toggleValidationClasses } from "./togleClasses";

$(document).ready(function () {
    $("#form").validate({
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 8
            }
        },
        ignore: ".ignore",
        onfocusout: function (element) {
            this.element(element);
        },
        highlight: function(element) {
            toggleValidationClasses(element, true);
        },
        unhighlight: function(element) {
            toggleValidationClasses(element, false);
        }
    });
})