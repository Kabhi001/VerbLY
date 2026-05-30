-- Update existing bookings from 'confirmed' to 'approved' status
-- Run this SQL query if you have existing bookings with 'confirmed' status

-- For SQLite (your current database)
UPDATE bookings 
SET status = 'approved' 
WHERE status = 'confirmed';

-- Check the results
SELECT id, student_id, tutor_id, status, start_time 
FROM bookings 
WHERE status = 'approved';

-- Count bookings by status
SELECT status, COUNT(*) as count 
FROM bookings 
GROUP BY status;
