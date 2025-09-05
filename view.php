<?php

class View
{
    public function __construct()
    {
        $this->keys = [];
	$this->selectedIndes = 0;
	$this->options = [];
    }
    // Показать меню с возможностью выбора стрелками
    // Возвращает выбранный ключ меню
    public function showInteractiveMenu(array $options)
    {
        $this->options = $options;
        $this->keys = array_keys($options);
        $this->selectedIndex = 0;

        $this->renderMenu();

	$continue = true;
	while ($continue)
	{
	    switch ($this->readKeyBlocking()){
                case "\033[A":
                    $this->selectedIndex = max(0, $this->selectedIndex - 1);
                    $this->renderMenu();
	            break;
	        case "\033[B":
                    $this->selectedIndex = min(count($this->keys) - 1, $this->selectedIndex + 1);
                    $this->renderMenu();
	            break;
		case "\n":
		case "\r":
		case "q":
                    $continue = false;
	            break;
            }
	}
        // Восстановить режим терминала
        echo "\033[2J\033[H";
        system('stty sane echo');
        return $this->keys[$this->selectedIndex];
    }


    private function renderMenu()
    {
        // Очистить экран и курсор в начало (ANSI escape)
        echo "\033[2J\033[H";
        echo "Используйте стрелки ↑ ↓ для выбора, Enter для подтверждения\n\n\r";

        foreach ($this->options as $key => $option) {
            if ($key === $this->keys[$this->selectedIndex]) {
                echo "\033[7m> $option\033[0m\n\r";
            } else {
                echo "  $option\n\r";
            }
        }
    }

    private function readKeyBlocking(): string
    {
        system('stty raw -echo');
        $input = fread(STDIN, 1);
        if ($input !== "\033") {
            return $input;
        }
        $input .= fread(STDIN, 1);
        $input .= fread(STDIN, 1);
        system('stty sane echo');
        return $input;
    }

    public function showItems(array $items)
    {
        if (empty($items)) {
            echo "Список пуст.\n\r";
            return;
        }

        echo "Список элементов:\n\r";
        foreach ($items as $index => $item) {
            echo "  " . ($index + 1) . ". $item\n\r";
        }
    }

    public function prompt(string $message): string
    {
        return readline($message);
    }

    public function showMessage(string $message, bool $readKey = false)
    {
        echo $message . "\n\r";
	if($readKey)
	{
            $this->readKeyBlocking();
	}
    }
}

