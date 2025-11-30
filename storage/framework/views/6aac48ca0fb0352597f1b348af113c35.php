<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 8px;">
        <h2 style="color: #2563eb; margin-top: 0;">Hello <?php echo e($user->first_name); ?>,</h2>
        
        <p>Thank you for registering with Money Transfer. Please verify your email address by clicking the button below:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="<?php echo e(route('verify.email', $token)); ?>" 
               style="display: inline-block; background-color: #2563eb; color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                Verify Email
            </a>
        </div>
        
        <p style="color: #666; font-size: 14px;">Or copy and paste this link into your browser:</p>
        <p style="color: #2563eb; font-size: 12px; word-break: break-all;"><?php echo e(route('verify.email', $token)); ?></p>
        
        <p style="color: #666; font-size: 14px; margin-top: 30px;">This link will expire in 1 hour.</p>
        
        <p style="color: #999; font-size: 12px; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
            If you didn't request this email, please ignore it.
        </p>
    </div>
</body>
</html>

<?php /**PATH C:\Users\User\Desktop\Money\MoneyProject\resources\views/emails/verify-email.blade.php ENDPATH**/ ?>