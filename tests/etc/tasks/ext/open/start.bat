@rem Stands in for the real opener, so the tests do not open anything
@if defined OPENED_FILE echo %2> "%OPENED_FILE%"
