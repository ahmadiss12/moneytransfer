# URL Encryption Notes

Sensitive IDs are encrypted before they appear in URLs. This reduces ID enumeration risk and adds a defense-in-depth layer on top of policies and middleware.

## Protected Routes

- User transaction detail: `/transactions/{encryptedId}`
- Agent transaction detail and actions: `/agent/transactions/{encryptedTransferId}`
- Agent commission detail: `/agent/commissions/{encryptedCommissionId}`
- Admin user detail: `/admin/users/{encryptedId}`
- Admin transfer detail: `/admin/transfers/{encryptedId}`
- Admin chat routes: `/admin/chat/{encryptedAgentId}`

## Helpers

The helper functions live in `app/Helpers/EncryptHelper.php` and are loaded through Composer autoload:

```php
$encryptedId = encryptId($transfer->id);
$id = decryptId($encryptedId);
```

## Behavior

- Invalid encrypted IDs return a forbidden response.
- Decryption failures are logged for audit review.
- Authorization checks still run after decryption.
- JavaScript can request encrypted IDs through the authenticated `/api/encrypt-id/{id}` endpoint.

## Security Note

URL encryption is not a replacement for authorization. It prevents easy guessing and tampering, while policies and middleware decide whether the current user is allowed to access the decrypted resource.
