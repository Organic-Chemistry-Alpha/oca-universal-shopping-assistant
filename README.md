<p align="center"><a href="https://organicchemistryalpha.com/"><img src="organic-chemistry-alpha-banner.svg" width="1152" alt="Organic Chemistry Alpha"></a></p>
<p align="center"><a href="https://github.com/user-attachments/assets/45520884-6dec-4de6-835a-070d9e9fe9cc"><img src="ocamol-mainnet.webp" width="960" alt="Emisja OCAMOL na Solana Mainnet"></a></p>
<p align="center"><a href="https://github.com/Organic-Chemistry-Alpha/ocamol-solana-guide"><img src="alphacoin-avatar.webp" width="384" alt="Animowana moneta OCAMOL"></a></p>
<p align="center"><a href="https://github.com/user-attachments/assets/93b951bf-2a3a-4285-83f1-c748f69da0e4"><img src="oca-universal-store-engine-en.webp" width="1152" alt="Universal Store Engine, English presentation"></a></p>
<p align="center"><a href="https://github.com/user-attachments/assets/7bf79034-387e-486b-a8ec-1d1ca386b05a"><img src="oca-universal-store-engine-pl.webp" width="1152" alt="Uniwersalny silnik sklepu, polska prezentacja"></a></p>
<p align="center"><a href="assistant-demo.mp4?raw=true"><img src="assistant-demo.webp" width="1152" alt="Asystent zakupowy OCA – prezentacja wtyczki. Kliknij, aby pobrać film MP4."></a></p>
<p align="center"><a href="assistant-demo-en.mp4?raw=true"><img src="assistant-demo-en.webp" width="1152" alt="OCA Universal Shopping Assistant – English presentation. Click to download the MP4."></a></p>

# OCA Universal Shopping Assistant

Wtyczka WordPress dla 18 profili OCA Universal Store Engine oraz samodzielnych sklepów WooCommerce. Po zmianie branży asystent pobiera opublikowaną ofertę właściwego sklepu. Kupujący ma dostęp do rozmowy na stronie głównej, w katalogu, na karcie produktu, w koszyku, kasie i na koncie.

[**Pobierz instalator ZIP 1.0.0**](oca-universal-shopping-assistant-1.0.0.zip?raw=true) · [Instrukcja PL / English](INSTALL.md) · [Film MP4 po polsku](assistant-demo.mp4?raw=true) · [English MP4](assistant-demo-en.mp4?raw=true) · [Suma SHA-256](SHA256SUMS.txt)

## Od pytania do zakupu
- **Znajdź produkt.** Zapytaj o nazwę, SKU lub numer CAS przypisany do produktu. Asystent korzysta z publicznych produktów aktywnego profilu, ich cen, atrybutów i dostępności.
- **Porównaj i wybierz.** Wskaż dwa wyniki do zestawienia. Prosty dostępny produkt możesz dodać do koszyka. Przy produkcie wariantowym wybierasz szczegóły na jego stronie. Płatność, dane klienta i zatwierdzenie zamówienia obsługuje kasa sklepu.
- **Zapytaj o sklep.** Informacje o dostawie, zwrotach i kontakcie pochodzą z opublikowanych stron przypisanych przez sprzedawcę. Historia zamówień otwiera się w obszarze konta WooCommerce. Dodatkowe odpowiedzi pochodzą z zatwierdzonych wpisów bazy wiedzy. Właściciel może podać publiczne kanały obsługi, w tym WhatsApp, Signal i Telegram.
- **Dostosuj rozmowę.** Interfejs obejmuje 25 języków, dyktowanie, odczyt odpowiedzi, powiększenie okna, preferencje sesji i 40 skórek. Nazwy produktów i strony sprzedawcy zachowują język treści źródłowej.
- **Dołącz plik.** PDF i obrazy są prywatnymi załącznikami sesji. Odczyt tekstu i OCR wymagają skonfigurowanego ekstraktora. Lokalna rozmowa nie wymaga zewnętrznego modelu. Integracja OpenAI jest opcjonalna.

## Narzędzia sprzedawcy
**Narzędzia → OCA Assistant Studio** sprawdza profil i widoczność produktów, strony WooCommerce, włączone metody dostawy i płatności oraz strony pomocy. Kontrola uruchamia się po otwarciu panelu i raz dziennie przez WP-Cron. Sprzedawca może jednym poleceniem przygotować brakujące szkice, przypisać istniejące strony i wybrać domyślną skórkę.

Automatyzacja obsługuje rozpoznanie profilu, wyszukiwanie, dobór odpowiedzi i kontrolę konfiguracji. Właściciel zatwierdza treści sklepu i konfiguruje bramki płatnicze oraz przewoźników. Wynik kontroli włączonej bramki opisuje jej ustawienie. Transakcję testową należy wykonać osobno.

## 40 skórek
Złota ikona Solaris nawiązuje do oryginalnego asystenta. Otwórz ustawienia rozmowy, aby wybrać jedną z 40 ikon. Wybór klienta jest zapamiętywany w jego przeglądarce.

![Galeria wszystkich 40 skórek](skins.webp)

## Ile kosztowałoby wykonanie przez firmę?
**19 200–40 000 zł netto** to szacowany koszt odtworzenia opisanego zakresu na polskim rynku, przy 96–160 godzinach i założonej stawce zespołu 200–250 zł netto za godzinę. Publiczny instalator jest bezpłatny. Kalkulacja z 9 grudnia 2026 r. opiera się na publicznych stawkach usług programistycznych i własnym szacunku godzin.

| Zakres prac | Godziny |
|---|---:|
| Integracja katalogu, 18 profili i ścieżki zakupowej | 32–52 |
| Panel sprzedawcy i automatyzacja przygotowania sklepu | 16–28 |
| Rozmowa, języki, głos i 40 skórek | 24–40 |
| Testy, dokumentacja i wydanie | 16–28 |
| Animowany baner i prezentacja | 8–12 |
| **Razem** | **96–160** |

Studio Kalmus podaje 200 zł/h za prace programistyczne, a Fluri podaje 250 zł/h za prace doraźne. Faktyczna oferta zależy m.in. od liczby integracji, testów urządzeń i niezależnej weryfikacji tłumaczeń. Hosting, dalsze utrzymanie, płatne wywołania modeli i zewnętrzny OCR rozlicza się oddzielnie. [Cennik Studio Kalmus](https://studiokalmus.com/uslugi/programista-na-godziny) · [Cennik Fluri](https://fluri.pl/programista-wordpress/)

## English
OCA Universal Shopping Assistant connects to the selected industry profile or a standalone WooCommerce shop. Buyers can search by name, SKU or CAS, compare products, choose from 40 launcher skins, speak or type in supported browsers, and continue to native cart, checkout and account pages. The merchant studio checks store readiness and prepares missing help-page drafts. A cloud model, OCR and store-specific providers are optional integrations. The estimated Polish agency rebuild cost is **PLN 19,200–40,000 excluding VAT**. [Install the plugin](INSTALL.md#english-quick-start)

## Źródła i licencja
Kod wtyczki wraz z plikami źródłowymi znajduje się w instalatorze. Adaptacja wywodzi się z OCA Smart Assistant 1.6.0 autorstwa Community Store contributors. Kod jest dostępny na licencji GPL-2.0-or-later. Banery OCA i OCAMOL oraz zdjęcia demonstracyjne obuwia w prezentacji pochodzą z projektu Organic Chemistry Alpha. [Oryginalna wtyczka](https://github.com/Organic-Chemistry-Alpha/organic-chemistry-alpha-community-store/blob/main/source/oca-smart-assistant.zip) · [OCA Universal Store Engine i informacje o materiałach](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/blob/main/NOTICES.md) · [Licencja](LICENSE)
