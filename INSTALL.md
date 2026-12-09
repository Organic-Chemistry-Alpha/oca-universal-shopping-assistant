# OCA Universal Shopping Assistant 1.0.0

## Instalacja
1. Włącz WooCommerce. Aby używać profili branżowych, włącz też OCA Universal Store Engine i wybierz profil w Narzędzia → OCA Store Engine.
2. Prześlij plik oca-universal-shopping-assistant-1.0.0.zip przez Wtyczki → Dodaj wtyczkę → Wyślij wtyczkę na serwer. Włącz wtyczkę. Wymaga PHP 8.3+ i WordPressa 6.9+.
3. Otwórz Narzędzia → OCA Assistant Studio. Wybierz domyślną ikonę. Przypisz opublikowane strony FAQ, dostawy, kontaktu i zwrotów albo przygotuj brakujące szkice. Uzupełnij dane sklepu i opublikuj strony po sprawdzeniu.
4. Odwiedź sklep jako klient. Otwórz ikonę, wybierz język, zapytaj o rzeczywisty produkt, porównaj dwa wyniki. Sprawdź zmianę profilu, produkt wariantowy, wybór skórki, koszyk oraz przejście do kasy.
5. W ustawieniach rozmowy klient może wybrać inną skórkę, włączyć głos na obsługiwanym urządzeniu, zmienić preferencje i wyczyścić sesję.

## Źródła wiedzy
Baza wiedzy AI przyjmuje wpisy z tytułem i treścią zatwierdzoną do publikacji dla klientów. Opublikowane wpisy bez hasła są przeszukiwane lokalnie. Dodaj do wpisu pola własne `oca_language` (np. pl), `oca_profile` (identyfikator z silnika) i `oca_source_url` (odnośnik w obrębie sklepu), jeśli chcesz ograniczyć jego zakres lub wskazać źródło. Wpisy bez ograniczeń są wspólne. Zapytanie przegląda do 120 ostatnio zmienionych kwalifikujących się wpisów i wybiera do czterech pasujących fragmentów. Stan produktu, cena i warianty pochodzą z opublikowanego katalogu WooCommerce. Wskazówki dotyczące dostawy i zwrotów powinny odzwierciedlać warunki danego sklepu.

## Głos, pliki i model
Podstawowe wyszukiwanie i odpowiedzi działają lokalnie bez klucza. Funkcje mowy korzystają z możliwości urządzenia, przeglądarki, uprawnień mikrofonu i dostępnych języków. Usługa rozpoznawania przeglądarki może przetwarzać nagranie online.

Załączniki PDF, JPG, PNG, GIF i WebP są przyjmowane przez oddzielny endpoint sesji. Limit wynosi 8 MB na plik i 3 pliki na wiadomość. Prywatny katalog tymczasowy musi być zapisywalny poza publicznym katalogiem witryny. Zużyte pliki są usuwane po przetworzeniu, porzucone wygasają po 30 minutach. Fizyczne sprzątanie porzuconych plików wymaga działającego WP-Cron. Tekst z dokumentów lub OCR wymaga adaptera ekstrakcji. Samo przesłanie dokumentu nie uruchamia OCR.

Opcjonalny adapter OpenAI Responses korzysta ze stałej `OCA_UA_OPENAI_API_KEY` ustawionej po stronie serwera. Opcjonalne `OCA_UA_OPENAI_MODEL` wybiera model (domyślnie gpt-4.1-mini), a `OCA_UA_DAILY_MODEL_REQUESTS` określa dzienny limit zapytań całej witryny (domyślnie 60 według UTC). Ustawiaj na serwerze tylko klucze własnego sklepu. Wbudowany adapter wymaga wyraźnego wyboru przez klienta. Wysyła pytanie, wybrane publiczne informacje i preferencje podane za zgodą. Działa na wiadomościach bez załączników. Odpowiedź lokalna pozostaje dostępna po błędzie integracji lub po wyczerpaniu limitu.

Filtry dla integratorów:
- `oca_ua_local_response` — generator lokalny, wykonywany na serwerze sklepu. Otrzymuje dotychczasowy wynik i kontekst rozmowy. Ten filtr służy wyłącznie do przetwarzania lokalnego. Wbudowany adapter chmurowy działa oddzielnie po zgodzie klienta.
- `oca_ai_extract_attachment_text` — treść odczytana przez własny ekstraktor. Argumenty: tekst i metadane prywatnego pliku.
- `oca_ai_validate_attachment` — integracja skanera. Argumenty: wynik, ścieżka tymczasowa, MIME i rozmiar.

## English quick start
Activate WooCommerce and, for industry-specific catalogues, select a profile in OCA Universal Store Engine. Upload the versioned installer in Plugins → Add Plugin → Upload Plugin. Use Tools → OCA Assistant Studio to select a default skin, review readiness and assign or draft the shipping, returns, contact and FAQ pages. Customers can pick one of 40 skins, change language, search and compare products, and continue through WooCommerce checkout. Prices and availability come from the active shop. Microphone and speech support depend on the browser. Text extraction needs an adapter. Optional cloud generation requires the merchant's server-side credentials and the customer's consent.
