USE vintera_db;

INSERT INTO products (category_id, name, description, price, image_url, is_featured)
SELECT categories.id, new_products.name, new_products.description, new_products.price, new_products.image_url, 0
FROM (
    SELECT 'Hot Espresso & Classics' AS category_name, 'Vanilla Flat White' AS name, 'A smooth double espresso finished with silky steamed milk and a touch of vanilla.' AS description, 620.00 AS price, 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&q=80' AS image_url
    UNION ALL SELECT 'Hot Espresso & Classics', 'Cafe Mocha', 'Rich espresso and dark chocolate blended with steamed milk and a light cocoa finish.', 690.00, 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=80'
    UNION ALL SELECT 'Iced Coffees & Cold Brew', 'Iced Caramel Latte', 'Chilled espresso and milk over ice, finished with a smooth caramel drizzle.', 690.00, 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600&q=80'
    UNION ALL SELECT 'Iced Coffees & Cold Brew', 'Vanilla Sweet Cream Cold Brew', 'Slow-steeped cold brew topped with house-made vanilla sweet cream.', 720.00, 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=600&q=80'
    UNION ALL SELECT 'Iced Coffees & Cold Brew', 'Iced Oat Milk Latte', 'Bold espresso shaken with chilled oat milk for a creamy, dairy-free cup.', 700.00, 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=600&q=80'
    UNION ALL SELECT 'Signature Frappes', 'Classic Coffee Frappe', 'A refreshing blend of espresso, milk, and ice topped with whipped cream.', 720.00, 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600&q=80'
    UNION ALL SELECT 'Signature Frappes', 'Vanilla Bean Frappe', 'Creamy vanilla bean and espresso blended with ice for a smooth coffee treat.', 740.00, 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&q=80'
    UNION ALL SELECT 'Signature Frappes', 'White Chocolate Frappe', 'Espresso and white chocolate blended with milk and a soft whipped topping.', 780.00, 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=80'
    UNION ALL SELECT 'Signature Frappes', 'Mocha Cookie Frappe', 'Chocolate espresso frappe blended with cookie pieces for a crisp finish.', 800.00, 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=600&q=80'
    UNION ALL SELECT 'Roasted Beans & Gear', 'Colombian Supremo Beans (250g)', 'Balanced medium roast with caramel sweetness and a gentle citrus finish.', 1950.00, 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=600&q=80'
    UNION ALL SELECT 'Roasted Beans & Gear', 'Brazilian Santos Beans (250g)', 'Smooth, full-bodied beans with toasted hazelnut and milk chocolate notes.', 1900.00, 'https://images.unsplash.com/photo-1587734195503-904fca47e0e9?w=600&q=80'
    UNION ALL SELECT 'Roasted Beans & Gear', 'Matte Black French Press', 'A durable 600 ml press for brewing a rich, full-bodied cup at home.', 2800.00, 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=600&q=80'
) AS new_products
INNER JOIN categories ON categories.name = new_products.category_name
LEFT JOIN products AS existing
    ON existing.category_id = categories.id
    AND existing.name = new_products.name
WHERE existing.id IS NULL;

UPDATE products
INNER JOIN categories ON categories.id = products.category_id
SET products.image_url = 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600&q=80'
WHERE products.name = 'Iced Caramel Latte'
    AND categories.name = 'Iced Coffees & Cold Brew';
