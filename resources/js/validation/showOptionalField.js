$('#form label').each(function () {
    let label = $(this);
    let labelFor = label.attr('for');
    let input = $('input[id="' + labelFor + '"], textarea[id="' + labelFor + '"]');

    if (input.attr('type') != 'checkbox' && input.attr('type') != 'file') {
        if (input.is('input') || input.is('textarea')) {
            if (input.attr('required') == 'required') {
                label.text(`${label.text()}`);
            } else {
                let opcional = 'opcional';
                label.append(`<span class='text-secondary'> - ${opcional.italics()}</span>`);
            }
        }
    }
});