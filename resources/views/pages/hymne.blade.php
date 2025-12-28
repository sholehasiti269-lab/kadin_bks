@extends('layouts.main')

@section('content')
<div style="background: linear-gradient(rgba(0, 31, 63, 0.9), rgba(0, 31, 63, 0.95)), url('https://www.transparenttextures.com/patterns/batik-fabric.png'); background-color: #001f3f; min-height: 100vh; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    
    <div style="position: relative; height: 450px; background-image: url('{{ asset('assets/images/batik.png') }}'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
        <div style="position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,31,63,0.7), rgba(0,31,63,0.3));"></div>
        
        <div style="position: relative; z-index: 10; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 50px 30px; border-radius: 25px; box-shadow: 0 25px 50px rgba(0,0,0,0.4); text-align: center; max-width: 900px; width: 90%; transform: translateY(140px); border-top: 8px solid #ffc107;">
            <p style="color: #001f3f; font-weight: 800; letter-spacing: 4px; text-transform: uppercase; font-size: 12px; margin-bottom: 10px;">Identitas Organisasi</p>
            <h1 style="color: #001f3f; font-size: clamp(28px, 5vw, 48px); font-weight: 900; margin: 0; line-height: 1.2;">Hymne & Mars <span style="color: #ffb400;">KADIN</span></h1>
            <div style="width: 60px; height: 4px; background: #ffb400; margin: 20px auto;"></div>
            <p style="color: #666; font-style: italic; margin: 0;">Kamar Dagang dan Industri Kabupaten Bengkalis</p>
        </div>
    </div>

    <div style="height: 180px;"></div>

    <div class="container" style="margin: 0 auto; padding: 0 20px; display: flex; flex-direction: column; align-items: center;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #fff; font-size: 28px; font-weight: 800; margin-bottom: 10px;">Sejarah KADIN Indonesia</h2>
            <div style="width: 80px; height: 3px; background: #ffc107; margin: 0 auto;"></div>
        </div>

        <div style="width: 100%; max-width: 700px; background: #fff; padding: 12px; border-radius: 25px; box-shadow: 0 20px 40px rgba(0,0,0,0.5); margin-bottom: 80px;">
            <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 18px; background: #000;">
                <iframe 
                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                    src="https://www.youtube.com/embed/J19KncQmXhU" 
                    title="Sejarah KADIN" frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 40px; padding-bottom: 100px; width: 100%; max-width: 1100px;">
            
            <div style="background: #fff; border-radius: 40px; padding: 45px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); border-bottom: 10px solid #ffc107;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 30px;">
                    <div style="width: 50px; height: 50px; background: #ffc107; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff;">
                        <i class="fas fa-music"></i>
                    </div>
                    <h3 style="color: #001f3f; font-size: 28px; font-weight: 800; margin: 0;">Hymne</h3>
                </div>
                <div style="color: #444; line-height: 1.8; font-size: 17px; font-style: italic; border-left: 4px solid #eee; padding-left: 20px;">
                    <p>Kamar Dagang dan Industri wadah kita bersama</p>
                    <p>Mitra Pemerintah membangun bangsa</p>
                    <p>Menciptakan iklim usaha yang sehat</p>
                    <p>Demi kemakmuran seluruh rakyat</p>
                    <p style="font-weight: 800; font-style: normal; color: #001f3f; margin-top: 25px;">REFF:</p>
                    <p>Majulah KADIN... Majulah Indonesia...</p>
                    <p>Baktimu nyata untuk nusa dan bangsa.</p>
                </div>
            </div>

            <div style="background: rgba(255,255,255,0.05); border-radius: 40px; padding: 45px; border: 1px solid rgba(255,255,255,0.1); border-bottom: 10px solid #3b82f6;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 30px;">
                    <div style="width: 50px; height: 50px; background: #3b82f6; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff;">
                        <i class="fas fa-drum"></i>
                    </div>
                    <h3 style="color: #fff; font-size: 28px; font-weight: 800; margin: 0;">Mars</h3>
                </div>
                <div style="color: #cbd5e1; line-height: 1.8; font-size: 17px; border-left: 4px solid rgba(255,255,255,0.1); padding-left: 20px;">
                    <p>Bangkitlah pengusaha Indonesia</p>
                    <p>Satukan langkahmu menuju masa depan</p>
                    <p>Berlandaskan Pancasila dan UUD Empat Lima</p>
                    <p>Tingkatkan daya saing di kancah dunia</p>
                    <div style="margin-top: 30px; text-align: center;">
                        <p style="font-weight: 900; font-size: 22px; color: #ffc107; letter-spacing: 2px;">KADIN JAYA!</p>
                        <p style="font-size: 12px; text-transform: uppercase; letter-spacing: 2px;">Membangun Ekonomi Negeri</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection