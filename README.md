# Jekyll Content Builder (PHP CLI)

CLI-приложение для генерации структуры Jekyll-сайта на основе YAML-данных.

Проект создан как pet-project с фокусом на архитектуру, SOLID и расширяемость,
а не на UI или фреймворки.

## ✨ Features

- CLI команда для генерации сайта
- Чтение данных из YAML
- Построение доменной модели (Part → Area → Course)
- Генерация директорий и Markdown-файлов
- Шаблонизация через Twig
- Stateless сервисы
- Чёткое разделение ответственности

## Принцип работы:

`_data` - папка с yml файлами, откуда берутся данные. Пример:
```yaml
- id: "1"
  name: "Backend"
  description: "Description example"
  file: "File name"
  areas:
    - name: "Area name."
      description: "Area description"
      id: "1"
      courses:
        - name: "Course name"
          id: "1"
```
После запуска команды в папке `_result` будут сгенерированы папки и файлы
```yaml
 _result/
└── 1/
    ├── 1/
    │   ├── 1/
    │   │   └── index.md
    │   └── index.md
    └── index.md
```

Создаваемые index.md будут заполнены данными из шаблонов, находящихся в папке `templates`


## Запуск

Приложение запускается командой 
```Makefile
make build file=name 
```


где `name` - имя файла (с расширением), находящегося в папке `_data`


