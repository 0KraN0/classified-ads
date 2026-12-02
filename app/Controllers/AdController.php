<?php
declare(strict_types=1);

final class AdController
{
    public function __construct(private Ad $ads, private Category $categories) {}

    public function index(): void
    {
        $categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
        $categoryId = $categoryId && $this->categories->find($categoryId) ? $categoryId : null;

        $rawSearch = $_GET['q'] ?? '';
        $searchQuery = is_string($rawSearch) ? trim($rawSearch) : '';
        $searchQuery = mb_substr($searchQuery, 0, 120);

        $categories = $this->categories->all();
        $selectedCategory = $categoryId !== null ? $this->categories->find($categoryId) : null;
        $ads = $this->ads->all($categoryId, $searchQuery !== '' ? $searchQuery : null);
        require __DIR__ . '/../Views/ads/index.php';
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $ad = $id ? $this->ads->find($id) : null;
        if (!$ad) {
            http_response_code(404);
            require __DIR__ . '/../Views/404.php';
            return;
        }
        require __DIR__ . '/../Views/ads/show.php';
    }

    public function create(): void
    {
        $this->requireLogin();
        $errors = [];
        $categories = $this->categories->all();
        require __DIR__ . '/../Views/ads/create.php';
    }

    public function store(): void
    {
        $this->requireLogin();
        [$data, $errors, $categories] = $this->validatedFormData();
        if ($errors) {
            require __DIR__ . '/../Views/ads/create.php';
            return;
        }
        $id = $this->ads->create($data['title'], $data['description'], $data['price'], $data['city'], $data['category_id'], (int) $_SESSION['user']['id']);
        header('Location: /ad?id=' . $id, true, 303);
        exit;
    }

    public function mine(): void
    {
        $this->requireLogin();
        $ads = $this->ads->allByUser((int) $_SESSION['user']['id']);
        require __DIR__ . '/../Views/ads/mine.php';
    }

    public function edit(): void
    {
        $this->requireLogin();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $ad = $id ? $this->ads->findOwned($id, (int) $_SESSION['user']['id']) : null;
        if (!$ad) {
            http_response_code(404);
            require __DIR__ . '/../Views/404.php';
            return;
        }
        $errors = [];
        $categories = $this->categories->all();
        require __DIR__ . '/../Views/ads/edit.php';
    }

    public function update(): void
    {
        $this->requireLogin();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $userId = (int) $_SESSION['user']['id'];
        $ad = $id ? $this->ads->findOwned($id, $userId) : null;
        if (!$ad) {
            http_response_code(404);
            require __DIR__ . '/../Views/404.php';
            return;
        }
        [$data, $errors, $categories] = $this->validatedFormData();
        if ($errors) {
            $ad = array_merge($ad, $data);
            require __DIR__ . '/../Views/ads/edit.php';
            return;
        }
        $this->ads->update($id, $userId, $data['title'], $data['description'], $data['price'], $data['city'], $data['category_id']);
        header('Location: /my-ads', true, 303);
        exit;
    }

    public function delete(): void
    {
        $this->requireLogin();
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id) $this->ads->delete((int) $id, (int) $_SESSION['user']['id']);
        header('Location: /my-ads', true, 303);
        exit;
    }

    private function requireLogin(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login', true, 303);
            exit;
        }
    }

    private function validatedFormData(): array
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $priceRaw = trim((string) ($_POST['price'] ?? ''));
        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
        $errors = [];
        $categories = $this->categories->all();
        if ($title === '' || mb_strlen($title) > 120) $errors[] = 'Название обязательно и должно быть не длиннее 120 символов.';
        if ($description === '') $errors[] = 'Описание обязательно.';
        if ($city === '' || mb_strlen($city) > 80) $errors[] = 'Укажите город (до 80 символов).';
        if (!is_numeric($priceRaw) || (float) $priceRaw < 0) $errors[] = 'Цена должна быть неотрицательным числом.';
        if (!$categoryId || !$this->categories->find((int) $categoryId)) $errors[] = 'Выберите существующую категорию.';
        return [[
            'title' => $title, 'description' => $description, 'city' => $city,
            'price' => is_numeric($priceRaw) ? (float) $priceRaw : 0.0,
            'category_id' => $categoryId ? (int) $categoryId : 0,
        ], $errors, $categories];
    }
}
