<h2>Quản lý sinh viên</h2>

<form id="student-form">
    <input type="hidden" name="id">
    <input name="code" placeholder="Mã SV">
    <input name="full_name" placeholder="Họ tên">
    <input name="email" placeholder="Email">
    <input name="dob" type="date">
    <button>Lưu</button>
</form>

<table border="1" width="100%">
    <thead>
        <tr>
            <th>STT</th><th>Mã</th><th>Tên</th><th>Email</th><th>Ngày sinh</th><th>Thao tác</th>
        </tr>
    </thead>
    <tbody id="student-list"></tbody>
</table>
