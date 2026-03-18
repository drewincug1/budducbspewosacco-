-- Sample Content for Buddu CBS PEWOSA Sacco

-- 1. Events
INSERT INTO `events` (`title`, `description`, `location`, `event_date`, `event_time`, `status`, `img_path`) VALUES
('Annual General Meeting 2026', 'Join us for the 2026 AGM to discuss the Saccos performance and future plans. All members are encouraged to attend.', 'Buddu Sacco Hall, Masaka', '2026-04-15', '10:00:00', 1, 'uploads/events/agm_2026.jpg'),
('Financial Literacy Workshop', 'Learn how to manage your finances, save better, and invest wisely. Open to both members and the general public.', 'Community Center, Kyotera', '2026-03-25', '09:00:00', 1, 'uploads/events/literacy_workshop.jpg'),
('Youth Empowerment Seminar', 'A special session for the youth in our community focusing on entrepreneurship and Sacco benefits.', 'Regional Office, Masaka City', '2026-05-10', '14:00:00', 1, 'uploads/events/youth_seminar.jpg');

-- 2. Blog Posts
INSERT INTO `blogs` (`title`, `slug`, `content`, `excerpt`, `status`, `author_id`, `banner_path`) VALUES
('Benefits of Joining Buddu CBS PEWOSA Sacco', 'benefits-of-joining-buddu-sacco', 'Buddu CBS PEWOSA Sacco offers a wide range of benefits including high interest on savings, affordable loans, and a supportive community. By joining us, you are taking a step towards financial freedom...', 'Discover why Buddu CBS PEWOSA Sacco is the right choice for your financial growth.', 1, 1, 'uploads/blog/benefits.jpg'),
('How to Manage Your Savings Effectively', 'how-to-manage-savings', 'Saving money is only half the battle; managing it effectively is what leads to long-term wealth. In this article, we explore strategies like the 50/30/20 rule and how Buddu Sacco can help you stay on track...', 'Tips and tricks for SACCO members to grow their savings faster.', 1, 1, 'uploads/blog/savings_tips.jpg'),
('Success Story: Mrs. Nakato Business Growth', 'success-story-nakato', 'Mrs. Nakato started with a small grocery shop. Through her diligent savings and a well-timed loan from Buddu Sacco, she has now expanded her business to three different locations...', 'Real stories from real members who transformed their lives with our support.', 1, 1, 'uploads/blog/success_nakato.jpg');

-- 3. Notices
INSERT INTO `notices` (`title`, `content`, `type`, `is_active`, `date_expires`) VALUES
('New Loan Interest Rates', 'We are pleased to announce a reduction in interest rates for development loans starting next month. Visit the office for details.', 'info', 1, '2026-06-30 23:59:59'),
('Scheduled System Maintenance', 'Our online portal will be undergoing scheduled maintenance this Sunday from 10:00 PM to 2:00 AM. We apologize for any inconvenience.', 'warning', 1, '2026-03-22 23:59:59'),
('Call for Board Nominations', 'The Sacco is looking for dedicated members to serve on the Board of Directors. Submit your application by the end of March.', 'info', 1, '2026-03-31 23:59:59');

-- 4. Members
INSERT INTO `members` (`member_no`, `firstname`, `lastname`, `phone`, `email`, `password`, `status`) VALUES
('MB001', 'David', 'Lwanga', '0700000001', 'david@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
('MB002', 'Sarah', 'Namukasa', '0700000002', 'sarah@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
('MB003', 'John', 'Mukasa', '0700000003', 'john@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active');
