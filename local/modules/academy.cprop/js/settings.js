function addNewRows() {
    var table = document.getElementById('many-fields-table');
    var row = document.createElement('tr');
    row.setAttribute('valign', 'top');
    row.innerHTML =
        '<td><input type="text" class="inp-code" size="20"></td>' +
        '<td><input type="text" class="inp-title" size="35"></td>' +
        '<td><input type="text" class="inp-sort" size="5" value="500"></td>' +
        '<td><select class="inp-type">__OPTIONS__</select></td>';
    table.appendChild(row);
}

document.addEventListener('change', function (e) {
    if (!e.target.classList.contains('inp-code')) {
        return;
    }

    var code = e.target.value;
    var row = e.target.closest('tr');

    row.querySelectorAll('input.inp-title, input.inp-sort, select.inp-type').forEach(function (el) {
        if (code.length <= 0) {
            el.removeAttribute('name');
            return;
        }

        var suffix = '_TYPE';

        if (el.classList.contains('inp-title')) {
            suffix = '_TITLE';
        } else if (el.classList.contains('inp-sort')) {
            suffix = '_SORT';
        }

        el.setAttribute('name', '__PREFIX__[' + code + suffix + ']');
    });
});

document.addEventListener('input', function (e) {
    if (e.target.classList.contains('inp-sort')) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    }
});
