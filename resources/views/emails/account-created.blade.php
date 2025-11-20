<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Compte créé</title>
   <style>
       body {
           font-family: Arial, sans-serif;
           line-height: 1.6;
           color: #333;
           max-width: 600px;
           margin: 0 auto;
           padding: 20px;
       }
       .header {
           background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
           color: white;
           padding: 30px;
           text-align: center;
           border-radius: 10px 10px 0 0;
       }
       .content {
           background: #f9f9f9;
           padding: 30px;
           border-radius: 0 0 10px 10px;
       }
       .info-box {
           background: white;
           padding: 20px;
           margin: 20px 0;
           border-left: 4px solid #667eea;
           border-radius: 5px;
       }
       .credentials {
           background: #fff3cd;
           border: 1px solid #ffc107;
           padding: 15px;
           margin: 20px 0;
           border-radius: 5px;
       }
       .code {
           font-size: 24px;
           font-weight: bold;
           color: #667eea;
           letter-spacing: 3px;
           text-align: center;
           margin: 10px 0;
       }
       .footer {
           text-align: center;
           margin-top: 30px;
           color: #666;
           font-size: 12px;
       }
       .warning {
           color: #d9534f;
           font-weight: bold;
       }
   </style>
</head>
<body>
   <div class="header">
       <h1>🎉 Bienvenue chez Gestion Comptes</h1>
       <p>Votre compte bancaire a été créé avec succès</p>
   </div>


   <div class="content">
       <p>Bonjour <strong>{{ $client->getNomComplet() }}</strong>,</p>


       <p>Nous sommes ravis de vous accueillir ! Votre compte bancaire a été créé avec succès.</p>


       <div class="info-box">
           <h3>📋 Informations de votre compte</h3>
           <p><strong>Numéro de compte :</strong> {{ $client->numeroCompte ?? 'N/A' }}</p>
           <p><strong>Titulaire :</strong> {{ $client->getNomComplet() }}</p>
           <p><strong>Email :</strong> {{ $client->email }}</p>
       </div>


       <div class="credentials">
           <h3>🔐 Vos identifiants de connexion</h3>
           <p><strong>Email :</strong> {{ $client->email }}</p>
           <p><strong>Mot de passe temporaire :</strong> <code>{{ $password }}</code></p>
          
           <p class="warning">⚠️ Veuillez changer votre mot de passe dès votre première connexion pour des raisons de sécurité.</p>
       </div>


       <div class="info-box">
           <h3>✅ Code de vérification</h3>
           <p>Pour activer votre compte, veuillez utiliser ce code :</p>
           <div class="code">{{ $code }}</div>
           <p style="text-align: center; color: #666; font-size: 12px;">Ce code expire dans 24 heures</p>
       </div>


       <div style="margin-top: 30px; padding: 20px; background: #e7f3ff; border-radius: 5px;">
           <h3>🚀 Prochaines étapes</h3>
           <ol>
               <li>Connectez-vous à votre compte avec vos identifiants</li>
               <li>Entrez le code de vérification ci-dessus</li>
               <li>Changez votre mot de passe temporaire</li>
               <li>Explorez votre tableau de bord</li>
           </ol>
       </div>


       <p style="margin-top: 30px;">Si vous n'avez pas demandé la création de ce compte, veuillez nous contacter immédiatement.</p>


       <p>Cordialement,<br>
       <strong>L'équipe Gestion Comptes</strong></p>
   </div>


   <div class="footer">
       <p>&copy; {{ date('Y') }} Gestion Comptes. Tous droits réservés.</p>
       <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre directement.</p>
   </div>
</body>
</html>


