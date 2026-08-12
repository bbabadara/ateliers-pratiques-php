# M11 — Policies, Events & Jobs (avancé)

**Durée** : 90–120 min  
**Livrable** : autorisation fine + événement d’emprunt + (option) job asynchrone

---

## Défi

1. Créez une **Policy** `BookPolicy` (`create`, `update`, `delete`).
2. Remplacez (ou complétez) les checks de rôle dans le contrôleur par `$this->authorize(...)`.
3. Émettez un event `BookBorrowed` à chaque emprunt réussi.
4. Listener : log ou notification « emprunt enregistré ».
5. (Option) Job `SendBorrowReminder` simulé en queue `sync` ou `database`.

---

## Notions clés

```bash
php artisan make:policy BookPolicy --model=Book
php artisan make:event BookBorrowed
php artisan make:listener LogBookBorrowed --event=BookBorrowed
```

Policy :

```php
public function create(User $user): bool
{
    return in_array($user->role, ['admin', 'bibliothecaire'], true);
}
```

Contrôleur :

```php
$this->authorize('create', Book::class);
```

Event dans le service :

```php
event(new BookBorrowed($borrow));
```

---

## Solution guidée (repères)

Enregistrement auto des policies (convention Laravel) via `AppServiceProvider` ou découverte.

Queue simple :

```bash
php artisan make:job SendBorrowReminder
# .env : QUEUE_CONNECTION=database
php artisan queue:table && php artisan migrate
php artisan queue:work
```

---

## Checklist

- [ ] `authorize` bloque correctement les lecteurs
- [ ] Event déclenché à l’emprunt (vérifiable dans les logs)
- [ ] Je sais expliquer Policy vs Middleware

## Réflexion

Quand utiliser un **middleware** (rôle global) vs une **policy** (ressource précise) ?
