INSERT INTO blog_posts (title, slug, excerpt, body_html, cover_path, category, status, published_at, author_name, meta_description)
VALUES (
  'Welcome to the Nasra School Blog',
  'welcome-to-the-nasra-school-blog',
  'A new space for campus news, events, and stories from across Karachi.',
  '<p>Nasra School is proud to launch our blog — a place to share campus life, achievements, and community moments.</p><h2>What you will find here</h2><ul><li>News from our five campuses</li><li>Event highlights</li><li>Stories from students and teachers</li></ul>',
  'uploads/blog/seed-cover.jpg',
  'news',
  'published',
  NOW(),
  'Nasra School',
  'Welcome to the Nasra School blog for campus news and stories.'
);
