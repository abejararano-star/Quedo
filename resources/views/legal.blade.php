@extends('layout')
@section('title', $terms ? 'Condiciones de uso' : 'Política de datos')
@section('content')
<article class="container page-space content-page">
    <h1>{{ $terms ? 'Condiciones de uso' : 'Política de tratamiento de datos' }}</h1>
    <p class="notice">Borrador para revisión · {{ App\Support\LegalConsent::VERSION }}</p>
    <p>Quilab · Chocó, Colombia · <a href="mailto:somosquedo@gmail.com">somosquedo@gmail.com</a></p>
    @if($terms)
        <h2>Consultas y estadías</h2>
        <p>Quedo permite explorar alojamientos y contactar a sus anfitriones. Consulta con el anfitrión la disponibilidad, el precio final y las condiciones antes de reservar.</p>
        <h2>Publicaciones y uso de la cuenta</h2>
        <p>Publica información veraz y fotos que tengas derecho a usar. Cuida tus credenciales y respeta los datos ajenos. Quedo revisa anuncios y permite reportar información inexacta o usos indebidos.</p>
    @else
        <h2>Datos y finalidades</h2>
        <p>Usamos nombre, correo, credenciales protegidas y datos de sesión para administrar cuentas. Guardamos favoritos e información de visitas y contactos para operar el catálogo y medir el servicio. Los anfitriones aportan información del alojamiento y medios de contacto para revisión y publicación.</p>
        <h2>Servicios externos</h2>
        <p>El acceso con Google es opcional. El mapa usa OpenStreetMap y solicita permiso al pulsar Mi ubicación. La conversación continúa en WhatsApp cuando eliges ese canal.</p>
        <h2>Derechos y contacto</h2>
        <p>Puedes pedir acceso, corrección, actualización o supresión de datos y revocar tu autorización cuando proceda. Envía tu solicitud al correo de atención de Quilab.</p>
    @endif
</article>
@endsection
