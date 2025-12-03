<!DOCTYPE html>
<html>
<head>
    <title>قائمة الطلاب</title>
</head>
<body>



<hr>
<h2>جدول الطلاب</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>الاسم</th>
        <th>رقم القيد</th>
    </tr>

    @foreach ($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->reg_number }}</td>
        </tr>
    @endforeach
</table>
<a href="{{ route('students.create') }}">
    <button>إضافة طالب جديد</button>
</a>


</body>
</html>