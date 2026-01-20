<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS -->
        <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
            integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh"
            crossorigin="anonymous"
        />

        <title>Aplikasi Permintaan</title>
    </head>

    <body>
        <table width="100%">
            <tr>
                <td>
                    <img
                        src="asset-admin/images/logo_pp.png"
                        width="100"
                        height="110"
                    />
                </td>
                <td align="center">
                    PEMERINTAH KOTA PADANG PANJANG
                    <br />
                    <b>DINAS KOMUNIKASI DAN INFORMATIKA</b><br />
                    Jl. Prof. M. Yamin No.2, Ps. Usang, Kec. Padang Panjang
                    Bar., Kota Padang Panjang, Sumatera Barat 27118
                    <br />
                    Email:<font color="blue"
                        ><u>kominfo.kotapadangpanjang@gmail.com</u></font
                    >
                </td>
            </tr>
        </table>
        <hr
            style="
                border-top: 2px solid black;
                margin-bottom: 1px;
                margin-top: 5;
            "
        />
        <br />

        <p align="right">
            <!-- Display the date here -->
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </p>

        <table width="100%">
            <tr>
                <td width="50% " style="padding-left: 35px">
                    <table width="100%">
                        <tr>
                            <td width="20%" valign="top">Nomor</td>
                            <td valign="top">:</td>
                            <td valign="top">/DISKOMINFO/</td>
                        </tr>
                        <tr>
                            <td valign="top">Sifat</td>
                            <td valign width="1%" ="top">:</td>
                            <td valign="top">Biasa</td>
                        </tr>
                        <tr>
                            <td valign="top">Lampiran</td>
                            <td valign="top">:</td>
                            <td valign="top">-</td>
                        </tr>
                        <tr>
                            <td valign="top">Hal</td>
                            <td valign="top">:</td>
                            <td valign="top">
                                Surat Permohonan Pembuatan Aplikasi
                            </td>
                        </tr>
                                
                    </table>
                </td>
                <td width="50%" style="padding-left: 150px">
                    <table width="100%">
                        <tr>
                            <td align="left" colspan="2">
                                Kepada<br />
                                Yth.<br />
                                Kepala Dinas Komunikasi dan Informatika Kota
                                Padang Panjang
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <br>
        <p style="padding-left: 36px;">Dengan Hormat,</p>

        <p align="justify" style="padding-left: 36px;">
            Dalam rangka peningkatan pelayanan publik E-Government peningkatan
            kinerja Dinas Komunikasi dan Informatika, Bersama ini kami sampaikan
            permohonan pembuatan aplikasi    dengan detail sebagai
            berikut:<br />
        </p>
       <table width="100%">
            <tr>
                <td width="30%" style="padding-left: 50px;"><b>Nama</b></td>
                <td>: {{ $permintaan->namaopd }}</td>
            </tr>
            <tr>
                <td width="30%" style="padding-left: 50px;"><b>No. Telp</b></td>
                <td>: {{ $permintaan->notelp }}</td>
            </tr>
            <tr>
                <td width="30%" style="padding-left: 50px;"><b>Penanggung Jawab</b></td>
                <td>: {{ $permintaan->pjopd }}</td>
            </tr>
            <tr>
                <td width="30%" style="padding-left: 50px;"><b>Nama Aplikasi</b></td>
                <td>: {{ $permintaan->namaapk }}</td>
            </tr>
            <tr>
                <td width="30%" style="padding-left: 50px;"><b>Deskripsi</b></td>
                <td>: {{ $permintaan->deskripsi }}</td>
            </tr>
            <tr>
                <td width="30%" style="padding-left: 50px;"><b>Tanggal Mulai</b></td>
                <td>: {{ $permintaan->tgldimulai }}</td>
            </tr>
            <tr>
                <td width="30%" style="padding-left: 50px;"><b>Tanggal Selesai</b></td>
                <td>: {{ $permintaan->tglselesai }}</td>
            </tr>
        </table>

        <br>
        <p style="padding-left: 36px;">
            Demikian surat ini kami buat, untuk dapat dipergunakan sebagaimana
            mestinya.
        </p>
        <br>
        <br>
        <p align="right">
            <b style="font-size: 14px;">KEPALA BIDANG E-GOVERNMENT<br>KOMUNIKASI DAN INFORMATIKA <br>KOTA PADANG PANJANG </br>
            <br />
            <br />
            <br />
            <br />
            <u><b>Rini Salmirawati S,Kom M,Si</b></u> <br />
            NIP. 197909242002122002
        </p>
    </body>
</html>