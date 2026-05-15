# Installation — martynchuk/yii2-tree

## 1. Install via Composer

```bash
composer require martynchuk/yii2-tree
```

For local development from this repository:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../martynchuk/yii2-tree"
        }
    ],
    "require": {
        "martynchuk/yii2-tree": "@dev"
    }
}
```

## 2. Configure the application

In `config/web.php` (and `config/console.php` for migrations):

```php
'bootstrap' => [
    // ...
    'martynchuk\yii2tree\Bootstrap',
],
'modules' => [
    'tree' => [
        'class' => 'martynchuk\yii2tree\Module',
        // Optional: delete branch with all children (default true)
        'deleteChildren' => true,
        // Optional: custom admin check when RBAC role "admin" is not used
        // 'adminAccess' => function ($action) {
        //     return !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin;
        // },
    ],
],
```

Ensure the user component is configured and, for default access control, the RBAC permission **`admin`** exists (e.g. via `martynchuk/yii2-user`).

## 3. Run migrations

```bash
php yii migrate --migrationPath=@martynchuk/yii2tree/migrations
```

This creates the `{{%category}}` table and a root node named **Root**.

## 4. Open the admin

Default URL (module id `tree`):

```
/tree/admin/index
```

- **Create:** `/tree/admin/create`
- **Update:** `/tree/admin/update?id=2`
- **Drag-and-drop:** on the index page — reorder siblings or nest under another category

## 5. Optional configuration

| Option | Default | Description |
|--------|---------|-------------|
| `deleteChildren` | `true` | Delete node with all descendants |
| `adminAccess` | `Yii::$app->user->can('admin')` | Callable to allow admin actions |
| `modelClasses['Category']` | bundled model | Replace with your own AR class |

## 6. Override views or models

```php
'modules' => [
    'tree' => [
        'class' => 'martynchuk\yii2tree\Module',
        'modelClasses' => [
            'Category' => 'app\models\Category',
        ],
    ],
],
```

Your model must use `creocoder\nestedsets\NestedSetsBehavior` and the same nested-set columns as the bundled migration.

## Sorting API

POST `/tree/admin/move` (AJAX, CSRF required):

| Parameter | Values |
|-----------|--------|
| `id` | Category ID being moved |
| `targetId` | Reference category ID |
| `position` | `before`, `after`, `child` |

Response JSON: `{"success": true}` or `{"success": false, "message": "..."}`.
