#!/bin/bash

# Script to import all required databases for IntegratedWebSystem

echo "Importing all databases..."

# Import registeredUsers database
echo "1. Importing registeredUsers database..."
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p < registeringUser.sql
if [ $? -eq 0 ]; then
    echo "✓ registeredUsers database imported successfully"
else
    echo "✗ Failed to import registeredUsers database"
fi

# Import shopping_cart database
echo "2. Importing shopping_cart database..."
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p < shopping_cart.sql
if [ $? -eq 0 ]; then
    echo "✓ shopping_cart database imported successfully"
else
    echo "✗ Failed to import shopping_cart database"
fi

# Import contentEdit database
echo "3. Importing contentEdit database..."
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p < contentEdit.sql
if [ $? -eq 0 ]; then
    echo "✓ contentEdit database imported successfully"
else
    echo "✗ Failed to import contentEdit database"
fi

echo ""
echo "Database import complete!"
echo "You can now test the application at: http://localhost/IntegratedWebSystem-main/"
