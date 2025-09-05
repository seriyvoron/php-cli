<?php

class Controller
{
    private $model;
    private $view;
    private $running = true;

    public function __construct(Model $model, View $view)
    {
        $this->model = $model;
        $this->view = $view;
    }

    public function run()
    {
        while ($this->running) {
            $choice = $this->view->showInteractiveMenu([
                1 => 'Показать элементы',
                2 => 'Добавить элемент',
                3 => 'Удалить элемент',
                4 => 'Сохранить список на диск',
                5 => 'Загрузить список с диска',
                0 => 'Выход'
            ]);

            switch ($choice) {
                case '1':
                    $items = $this->model->getItems();
		    $this->view->showItems($items);
		    $this->view->showMessage("Нажмите любую клавишу", true);
                    break;

                case '2':
                    $newItem = $this->view->prompt("Введите новый элемент: ");
                    if ($newItem !== '') {
                        $this->model->addItem($newItem);
                        $this->view->showMessage("Элемент добавлен.");
                    } else {
                        $this->view->showMessage("Пустой элемент не добавлен.");
                    }
                    break;

                case '3':
                    $items = $this->model->getItems();
                    if (empty($items)) {
                        $this->view->showMessage("Список пуст, нечего удалять.");
                        break;
                    }
                    $this->view->showItems($items);
                    $indexStr = $this->view->prompt("Введите номер элемента для удаления: ");
                    $index = intval($indexStr) - 1;
                    if ($this->model->removeItem($index)) {
                        $this->view->showMessage("Элемент удалён.");
                    } else {
                        $this->view->showMessage("Неверный номер элемента.");
                    }
                    break;

                case '4':
                    if ($this->model->save()) {
                        $this->view->showMessage("Список успешно сохранён.");
                    } else {
                        $this->view->showMessage("Ошибка при сохранении списка.");
                    }
                    break;

                case '5':
                    if ($this->model->load()) {
                        $this->view->showMessage("Список успешно загружен.");
                    } else {
                        $this->view->showMessage("Ошибка при загрузке списка или файл не найден.");
                    }
                    break;

                case '0':
                    $this->running = false;
                    $this->view->showMessage("Выход из приложения.");
                    break;

                default:
                    $this->view->showMessage("Неверный выбор, попробуйте снова.");
            }
            echo "\n";
        }
    }
}

