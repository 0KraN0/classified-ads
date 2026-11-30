<?php
declare(strict_types=1);

final class AdController
{
    public function __construct(private Ad $ads, private Category $categories) {}

    public function index(): void
    {
        $categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
        $categoryId = $categoryId && $this->categories->find($categoryId) ? $categoryId : null;
        $categories = $this->categories->all();
        $selectedCategory = $categoryId !== null ? $this->categories->find($categoryId) : null;
        $ads = $this->ads->all($categoryId);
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
        if (empty($_SESSION['user'])) {
            header('Location: /login', true, 303);
            exit;
        }

        $errors = [];
        $categories = $this->categories->all();
        require __DIR__ . '/../Views/ads/create.php';
    }

    public function store(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login', true, 303);
            exit;
        }

        $title = trim((string) ($_POST['title'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $priceRaw = trim((string) ($_POST['price'] ?? ''));
        $categoryRaw = $_POST['category_id'] ?? '';
        $categoryId = filter_var($categoryRaw, FILTER_VALIDATE_INT);
        $errors = [];
        $categories = $this->categories->all();

        if ($title === '' || mb_strlen($title) > 120) $errors[] = 'Название обязательно и должно быть не длиннее 120 символов.';
        if ($description === '') $errors[] = 'Описание обязательно.';
        if ($city === '' || mb_strlen($city) > 80) $errors[] = 'Укажите город (до 80 символов).';
        if (!is_numeric($priceRaw) || (float) $priceRaw < 0) $errors[] = 'Цена должна быть неотрицательным числом.';
        if (!$categoryId || !$this->categories->find((int) $categoryId)) $errors[] = 'Выберите существующую категорию.';

        if ($errors) {
            require __DIR__ . '/../Views/ads/create.php';
            return;
        }

        $id = $this->ads->create(
            $title,
            $description,
            (float) $priceRaw,
            $city,
            (int) $categoryId,
            (int) $_SESSION['user']['id']
        );
        header('Location: /ad?id=' . $id, true, 303);
        exit;
    }
}
