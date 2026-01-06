<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">
<meta name="keywords" content="">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet"> {{-- Fonts --}}
<link href="{{ asset('assets/css/utils/nucleo/nucleo.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/css/utils/nucleo/nucleo-icons.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/css/utils/nucleo/nucleo-svg.css') }}" rel="stylesheet" /> {{-- Nucleo --}}
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/favicon/apple-touch-icon.png') }}">
{{-- Favicon --}}
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon/favicon-16x16.png') }}">
<link rel="manifest" href="{{ asset('img/favicon/site.webmanifest') }}">
<link rel="stylesheet" href="{{ asset('assets/css/utils/fa/css/all.min.css') }}" /> {{-- FA --}}
<link href="{{ asset('assets/css/core/argon.css') }}?v=1.2.0" rel="stylesheet" />
<link href="{{ asset('assets/css/shared/styles.css') }}" rel="stylesheet"> {{-- Css Files --}}
<link href="{{ asset('assets/css/utils/filepond.css') }}" rel="stylesheet" /> {{-- File Pond --}}
<link href="{{ asset('assets/css/utils/datatables.bootstrap4.min.css') }}" rel="stylesheet" /> {{-- DataTables --}}
<link href="{{ asset('assets/css/utils/datatables.rowReorder.min.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/css/utils/datatables.responsive.min.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/css/utils/buttons.bootstrap4.min.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/css/utils/select2.min.css') }}" rel="stylesheet" /> {{-- Select --}}
<link href="{{ asset('assets/css/utils/toastr.min.css') }}" rel="stylesheet" /> {{-- Notif --}}

<style>
    .container1 {
  display: flex;
  flex-wrap: nowrap;
  width: 100%;
  padding: 0;
  margin: 0
}

.plant{
    border: 2px solid black;
    margin-bottom: 5px;
    border-radius: 10px;
    border-color: #b4b2b1;
}


.plant-specs li{
    margin: 0px;
    padding: 0px;
    font-size: 15px
}

.plant-details p{
    margin-top: 10px
}

.plants-list {
  width: 70%;
  padding: 1rem;

  max-height: 900px;
  overflow: auto;
  scrollbar-width: thin
}

.plants-list::-webkit-scrollbar {
    width: 12px;
}

.plants-list::-webkit-scrollbar-track {
    -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3); 
    border-radius: 10px;
}

.plants-list::-webkit-scrollbar-thumb {
    border-radius: 10px;
    -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.5); 
}

.plants-list ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

.plants-list li.plant {
  cursor: pointer;
  padding: 1rem;
}

.plants-list li.plant:hover {
  background-color: #eee;
}

.plant-specs >ul> li{
    font-size: 15px
}

.plant-details {
  width: 100%;
  padding: 1rem;
}

.plant-info {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
}

.plant-info p {
  flex: 1 1 auto;
}

.plant-info img {
  width: 100%;
  max-width: 300px;
  flex: 1 1 auto;
}

.google-map {
  flex: 1 1 auto;
  height: 300px;
  border: 1px solid #ddd;
}


.plants-list::-webkit-scrollbar {
    width: 40px;
}


​

</style>