<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Praktikum 9 Laravel')</title>
    <style>
        *{box-sizing:border-box}body{font:16px/1.5 system-ui,Arial,sans-serif;background:#f4f7fb;color:#15243b;margin:0}
        header{background:#162b4b;color:#fff;padding:18px 0}main,header>div{max-width:1040px;margin:auto;padding:0 20px}
        nav{display:flex;gap:16px;flex-wrap:wrap}nav a{color:#fff;text-decoration:none;font-weight:600}
        main{padding-top:30px;padding-bottom:50px}a.btn,button{background:#1768cc;color:#fff;padding:9px 15px;border:0;border-radius:7px;text-decoration:none;cursor:pointer;display:inline-block}
        a.btn.secondary{background:#546783}button.danger{background:#b72c36}a.small,button.small{font-size:13px;padding:6px 9px}
        .card{background:#fff;border:1px solid #dae2ee;box-shadow:0 6px 18px #15243b0d;border-radius:12px;padding:24px;margin-top:16px}
        .bar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
        table{border-collapse:collapse;width:100%;margin-top:16px}th,td{padding:10px;text-align:left;border-bottom:1px solid #e4eaf3}th{background:#eff4fb}
        label{display:block;font-weight:600;margin:14px 0 5px}input,textarea,select{width:100%;padding:10px;border:1px solid #bfcadd;border-radius:6px;font:inherit}
        textarea{min-height:92px}.actions{display:flex;gap:7px;flex-wrap:wrap;align-items:center}.actions form{display:inline}
        .success{background:#e8f8ee;border:1px solid #b9e7c8;padding:12px;border-radius:7px}.errors{background:#ffecef;border:1px solid #f0b4bc;padding:12px;border-radius:7px}
        .muted{color:#64738b}p{margin-top:10px}
        @media(max-width:640px){table{display:block;overflow-x:auto;white-space:nowrap}}
    </style>
</head>
<body>
<header><div><nav>
    <a href="{{ route('categories.index') }}">Kategori</a>
    <a href="{{ route('products.index') }}">Produk</a>
</nav></div></header>
<main>
    <h1>@yield('heading', 'Praktikum 9 Laravel')</h1>
    @if(session('success'))<p class="success">{{ session('success') }}</p>@endif
    @if($errors->any())
        <div class="errors"><strong>Periksa kembali input:</strong><ul>
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul></div>
    @endif
    @yield('content')
</main>
</body>
</html>
