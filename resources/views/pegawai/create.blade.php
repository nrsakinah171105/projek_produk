<!Doctype html>
<html>
    <head>
        <title>membuat CRUD pada laravel</title>
    </head>
    <body>
        <h3>data pegawai</h3>
        <a href="/pegawai">kembali</a>
        <br/>
        <br/>
        <form action="{{ route('pegawai.store')}}" method="post">
            @csrf
            nama <input type="text" name="name" required="required"> <br> <br/>
            nama <input type="text" name="jabatan" required="required"> <br> <br/>
            nama <input type="number" name="no_hp" required="required"> <br> <br/>
            <input type="submit" value="simpan data">
        </form>
    </body>
</html>