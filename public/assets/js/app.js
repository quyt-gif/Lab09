$(function () {
    loadData();

    function loadData() {
        $.get('?c=student&a=api&action=list', function (res) {
            let html = '';
            if (res.data.length === 0) {
                html = '<tr><td colspan="6">Chưa có dữ liệu</td></tr>';
            }
            $.each(res.data, function (i, sv) {
                html += `
    <tr>
    <td>${i + 1}</td>
    <td>${sv.code}</td>
    <td>${sv.full_name}</td>
    <td>${sv.email}</td>
    <td>${sv.dob ?? ''}</td>
    <td>
        <button class="edit"
            data-id="${sv.id}"
            data-code="${sv.code}"
            data-full_name="${sv.full_name}"
            data-email="${sv.email}"
            data-dob="${sv.dob ?? ''}"
        >Sửa</button>

        <button class="delete" data-id="${sv.id}">Xóa</button>
    </td>
</tr>`;

            });
            $('#student-list').html(html);
        });
    }

    $('#student-form').submit(function (e) {
        e.preventDefault();
        let id = $('[name=id]').val();
        let action = id ? 'update' : 'create';

        $.post(`?c=student&a=api&action=${action}`, $(this).serialize(), function (res) {
            alert(res.message);
            $('#student-form')[0].reset();
            loadData();
        });
    });

   $(document).on('click', '.edit', function () {
    $('[name=id]').val($(this).data('id'));
    $('[name=code]').val($(this).data('code'));
    $('[name=full_name]').val($(this).data('full_name'));
    $('[name=email]').val($(this).data('email'));
    $('[name=dob]').val($(this).data('dob'));
});


    $(document).on('click', '.delete', function () {
        if (!confirm('Xóa sinh viên?')) return;
        $.post('?c=student&a=api&action=delete', { id: $(this).data('id') }, function () {
            loadData();
        });
    });
});
