
$(function () {
    loadBooks();

    $('#bookForm').on('submit', function (e) {
        e.preventDefault();

        const form = this;
        const id = $('[name=id]').val();
        const action = id ? 'update' : 'create';

        $.ajax({
            url: 'index.php?controller=book&action=api&do=' + action,
            type: 'POST',
            data: $(form).serialize(),
            dataType: 'json',
            success: function (res) {
                alert(res.message);
                if (res.success) {
                    form.reset();
                    $('[name=id]').val('');
                    loadBooks();
                }
            }
        });
    });
});

function loadBooks() {
    $.getJSON('index.php?controller=book&action=api&do=list', function (res) {
        let html = '';

        if (res.data.length === 0) {
            html = '<tr><td colspan="6">Chưa có dữ liệu</td></tr>';
        } else {
            res.data.forEach((b, i) => {
                html += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${b.isbn}</td>
                    <td>${b.title}</td>
                    <td>${b.author}</td>
                    <td>${b.quantity}</td>
                    <td>
                        <button onclick='editBook(${JSON.stringify(b)})'>Sửa</button>
                        <button onclick='deleteBook(${b.id})'>Xóa</button>
                    </td>
                </tr>`;
            });
        }

        $('#bookTable').html(html);
    });
}

function editBook(b) {
    Object.keys(b).forEach(k => {
        $(`[name="${k}"]`).val(b[k]);
    });
}

function deleteBook(id) {
    if (!confirm('Xóa sách này?')) return;

    $.post(
        'index.php?controller=book&action=api&do=delete',
        { id },
        function () {
            loadBooks();
        },
        'json'
    );
}
