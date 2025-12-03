<!DOCTYPE html>
<html>
<head>
    <title>قائمةjkhjhkjhkjhjk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            input {
                background-color: #f0f0f0;
                padding: 10px;  
                margin: 5px;
                border: 1px solid #ccc;
                 
            }
            button {
                
                background-color: #4CAF50;
                color: white;
                padding: 10px 15px;
                border: none;
                cursor: pointer;
            }
            button:hover {
                background-color: #45a049;
            }
background-color: #d7fac5ff;
            margin: 20px;

        }
    </style>
</head>
<body>


<h2>إضافة طالب</h2>

@if (session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<form method="POST" action="/students">
    @csrf
    <input type="text" name="name" placeholder="اسم الطالب" required>
    <input type="text" name="reg_number" placeholder="رقم القيد" required>
    <button type="submit">إضافة</button>
</form>
<a href="{{ route('students.index') }}">
    <button>عرض الطلاب</button>
</a>



</body>
</html>
