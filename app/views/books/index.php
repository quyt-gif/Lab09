<h3>Quản lý Sách</h3>

<div class="card p-3 mb-3">
    <form id="bookForm">
        <input type="hidden" name="id" id="id">

        <input type="text" name="isbn" id="isbn" placeholder="ISBN">
        <input type="text" name="title" id="title" placeholder="Tên sách">
        <input type="text" name="author" id="author" placeholder="Tác giả">
        <input type="text" name="category" id="category" placeholder="Thể loại">
        <input type="number" name="quantity" id="quantity" placeholder="SL">

        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
</div>

<table class="table table-bordered">
    <thead class="table-primary">
        <tr>
            <th>STT</th>
            <th>ISBN</th>
            <th>Tên</th>
            <th>Tác giả</th>
            <th>SL</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody id="bookTable"></tbody>
</table>
<script>
loadBooks();

document.getElementById('bookForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('?controller=book&action=api&do=create', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(r => {
        if (r.success) {
            this.reset();
            loadBooks();
        } else {
            alert(r.message);
        }
    });
});

function loadBooks() {
    fetch('?controller=book&action=api&do=list')
        .then(res => res.json())
        .then(r => {
            let html = '';
            r.data.forEach((b, i) => {
                html += `
                    <tr>
                        <td>${i+1}</td>
                        <td>${b.isbn}</td>
                        <td>${b.title}</td>
                        <td>${b.author}</td>
                        <td>${b.quantity}</td>
                        <td>
                            <button class="btn btn-danger btn-sm"
                                onclick="deleteBook(${b.id})">Xóa</button>
                        </td>
                    </tr>
                `;
            });
            document.getElementById('bookTable').innerHTML = html;
        });
}

function deleteBook(id) {
    if (!confirm('Xóa sách này?')) return;

    const fd = new FormData();
    fd.append('id', id);

    fetch('?controller=book&action=api&do=delete', {
        method: 'POST',
        body: fd
    })
    .then(() => loadBooks());
}
</script>
