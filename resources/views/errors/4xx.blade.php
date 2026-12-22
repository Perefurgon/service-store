@include('errors.page', ['code' => $exception->getStatusCode(), 'heading' => 'Некорректный запрос', 'text' => 'Сервер не смог обработать запрос.'])
