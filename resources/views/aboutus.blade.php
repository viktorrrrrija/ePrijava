<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center space-x-2">
            <span>Informacije</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6">
            <h1 class="text-3xl font-bold mb-4 text-center">O nama</h1>
            <p class="text-gray-700 mb-4 text-justify">
                Dobrodošli na <strong>ePrijavu</strong>, online platformu namenjenu studentima i kandidatima koji žele jednostavniji i brži način prijavljivanja na konkurse za upis osnovnih akademskih studija Univerziteta u Kragujevcu.
                Naš cilj je da digitalizujemo proces prijave i smanjimo papirologiju, greške i čekanja.
                <br>
                Kandidati imaju priliku da se prijave na 
                <span style="color: #60763c;">11 fakulteta</span> 
                i čak 
                <span style="color: #d83848;">63 studijska programa</span> 
                osnovnih akademskih studija.
            </p>

            <h2 class="text-2xl font-semibold mt-6 mb-2">Naša misija</h2>
            <p class="text-gray-700 mb-4 text-justify">
                Da omogućimo transparentan, efikasan i pouzdan sistem elektronske prijave koji povezuje kandidate i fakultete na moderniji način.
            </p>

            <h2 class="text-2xl font-semibold mt-6 mb-2">Naša vizija</h2>
            <p class="text-gray-700 mb-4 text-justify">
                Verujemo da visoko obrazovanje treba da bude dostupno svima — jednostavno, brzo i bez nepotrebnih prepreka.
                Zato stalno unapređujemo naš sistem da bismo olakšali proces upisa i komunikacije između studenata i obrazovnih institucija.
            </p>

            <h2 class="text-2xl font-semibold mt-6 mb-2">Dodatne informacije</h2>
            <ul class="text-gray-700 list-none space-y-1">
                <li><a href="{{ route('guest.info') }}" class="hover:underline text-blue-600"> Spisak smerova i fakulteta </a></li>
                <li><a href="https://www.kg.ac.rs/" class="hover:underline text-blue-600"> Zvanični sajt univerziteta </a></li>
                <li></li>
            </ul>
        </div>

        <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-6 text-center mt-10 border-t-4 border-indigo-500">
            
            <p><span class="font-semibold">Autor</span></p>
            <img class="w-32 h-32 rounded-lg mx-auto mb-4 border-2 border-indigo-200 object-cover" src="{{ asset('images/mojaslika.jpg') }}" alt="Moja slika">

            <h2 class="text-2xl font-bold text-gray-800 mb-1">Viktorija Urošević</h2>

            <p class="text-gray-500 mb-2">Broj indeksa: 60/2021</p>

            <div class="mt-2 text-gray-700 space-y-1">
                <p><span class="font-semibold">Predmet:</span> Internet programiranje 2025</p>
            </div>

            <div class="mt-4">
                <a href="60-2021@ftn.edu.rs" class="text-indigo-600 hover:underline">Kontaktiraj autora</a>
            </div>
        </div>
    </div>
</x-app-layout>
