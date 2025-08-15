export function toggleValidationClasses(element, isInvalid) {
    $(element).toggleClass('is-invalid', isInvalid)
              .toggleClass('is-valid', !isInvalid);
}