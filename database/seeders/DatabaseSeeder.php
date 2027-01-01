<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's demo database with repeatable records.
     */
    public function run(): void
    {
        $timestamp = '2026-12-31 12:00:00';
        $password = Hash::make('demo2026');

        $branches = [
            1 => 'Information Technology',
            2 => 'Computer Engineering',
            3 => 'Mechanical',
            4 => 'Civil',
            5 => 'Electrical',
        ];

        foreach ($branches as $branchId => $branchName) {
            DB::table('branches')->updateOrInsert(
                ['id' => $branchId],
                [
                    'name' => $branchName,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );
        }

        DB::table('users')->updateOrInsert(
            ['id' => 1],
            [
                'name' => 'Demo Administrator',
                'email' => 'admin@example.com',
                'username' => 'admin',
                'role' => 'admin',
                'password' => $password,
                'must_change_password' => false,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        );

        $students = [
            [
                'user_id' => 2,
                'name' => 'Riya Mehta',
                'username' => '230000116001',
                'email' => 'riya.mehta@example.com',
                'branch_id' => 1,
                'date_of_birth' => '2005-03-14',
                'blood_group' => 'B+',
                'contact_no' => '9000000001',
                'address' => '12, Sample Society, Chandkheda, Ahmedabad',
            ],
            [
                'user_id' => 3,
                'name' => 'Dev Patel',
                'username' => '230000116002',
                'email' => 'dev.patel@example.com',
                'branch_id' => 2,
                'date_of_birth' => '2005-06-02',
                'blood_group' => 'O+',
                'contact_no' => '9000000002',
                'address' => '24, River View, Ahmedabad',
            ],
            [
                'user_id' => 4,
                'name' => 'Nisha Desai',
                'username' => '230000116003',
                'email' => 'nisha.desai@example.com',
                'branch_id' => 3,
                'date_of_birth' => '2005-01-11',
                'blood_group' => 'A+',
                'contact_no' => '9000000003',
                'address' => '6, Green Park, Ahmedabad',
            ],
            [
                'user_id' => 5,
                'name' => 'Karan Joshi',
                'username' => '230000116004',
                'email' => 'karan.joshi@example.com',
                'branch_id' => 4,
                'date_of_birth' => '2004-09-19',
                'blood_group' => 'AB+',
                'contact_no' => '9000000004',
                'address' => '19, Sunrise Society, Ahmedabad',
            ],
            [
                'user_id' => 6,
                'name' => 'Meera Rao',
                'username' => '230000116005',
                'email' => 'meera.rao@example.com',
                'branch_id' => 5,
                'date_of_birth' => '2005-04-03',
                'blood_group' => 'O-',
                'contact_no' => '9000000005',
                'address' => '31, Lake Road, Ahmedabad',
            ],
            [
                'user_id' => 7,
                'name' => 'Harsh Trivedi',
                'username' => '230000116006',
                'email' => 'harsh.trivedi@example.com',
                'branch_id' => 1,
                'date_of_birth' => '2004-11-22',
                'blood_group' => 'A-',
                'contact_no' => '9000000006',
                'address' => '8, Shanti Nagar, Ahmedabad',
            ],
            [
                'user_id' => 8,
                'name' => 'Asha Shah',
                'username' => '230000116007',
                'email' => 'asha.shah@example.com',
                'branch_id' => 1,
                'date_of_birth' => '2005-08-17',
                'blood_group' => 'B+',
                'contact_no' => '9000000007',
                'address' => '42, Sample Road, Ahmedabad',
            ],
            ...$this->additionalStudents(),
        ];

        foreach ($students as $student) {
            DB::table('users')->updateOrInsert(
                ['id' => $student['user_id']],
                [
                    'name' => $student['name'],
                    'email' => $student['email'],
                    'username' => $student['username'],
                    'role' => 'student',
                    'password' => $password,
                    'must_change_password' => false,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            DB::table('students')->updateOrInsert(
                ['user_id' => $student['user_id']],
                [
                    'enrollment_no' => $student['username'],
                    'branch_id' => $student['branch_id'],
                    'admission_year' => 2023,
                    'course_end_year' => 2027,
                    'date_of_birth' => $student['date_of_birth'],
                    'blood_group' => $student['blood_group'],
                    'contact_no' => $student['contact_no'],
                    'address' => $student['address'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );
        }

        foreach (array_slice($students, 0, 6) as $index => $student) {
            $requestId = 1001 + $index;
            $photoDocumentId = 11001 + ($index * 3);
            $signatureDocumentId = $photoDocumentId + 1;
            $admissionDocumentId = $photoDocumentId + 2;
            $cardNumber = sprintf('VGEC/2024/%03d', 100 + $index);
            $filePrefix = strtolower(str_replace(' ', '-', $student['name']));

            DB::table('id_requests')->updateOrInsert(
                ['id' => $requestId],
                [
                    'student_id' => $student['user_id'],
                    'request_type' => 'new',
                    'full_name' => $student['name'],
                    'date_of_birth' => $student['date_of_birth'],
                    'blood_group' => $student['blood_group'],
                    'contact_no' => $student['contact_no'],
                    'email' => $student['email'],
                    'address' => $student['address'],
                    'requested_fields' => null,
                    'status' => 'approved',
                    'rejection_reason' => null,
                    'submitted_at' => '2026-12-20 10:00:00',
                    'reviewed_at' => '2026-12-22 10:00:00',
                    'reviewed_by' => 1,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $documents = [
                [
                    'id' => $photoDocumentId,
                    'document_type' => 'photograph',
                    'file_name' => $filePrefix . '-photo.jpg',
                ],
                [
                    'id' => $signatureDocumentId,
                    'document_type' => 'signature',
                    'file_name' => $filePrefix . '-signature.png',
                ],
                [
                    'id' => $admissionDocumentId,
                    'document_type' => 'admission_letter',
                    'file_name' => $filePrefix . '-admission.pdf',
                ],
            ];

            foreach ($documents as $document) {
                DB::table('documents')->updateOrInsert(
                    ['id' => $document['id']],
                    [
                        'request_id' => $requestId,
                        'document_type' => $document['document_type'],
                        'file_name' => $document['file_name'],
                        'file_path' => 'demo/' . $document['file_name'],
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ],
                );
            }

            DB::table('id_cards')->updateOrInsert(
                ['id' => 2001 + $index],
                [
                    'card_no' => $cardNumber,
                    'version' => 1,
                    'student_id' => $student['user_id'],
                    'request_id' => $requestId,
                    'full_name' => $student['name'],
                    'date_of_birth' => $student['date_of_birth'],
                    'blood_group' => $student['blood_group'],
                    'contact_no' => $student['contact_no'],
                    'email' => $student['email'],
                    'address' => $student['address'],
                    'photo_document_id' => $photoDocumentId,
                    'signature_document_id' => $signatureDocumentId,
                    'status' => 'active',
                    'issued_at' => '2026-12-29 10:00:00',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );
        }

        $this->seedNewIdRequests(array_slice($students, 19, 5), $timestamp);
        $this->seedChangeRequests($students, $timestamp);
    }

    /**
     * Create twelve students without ID cards and five students awaiting new IDs.
     *
     * @return array<int, array<string, mixed>>
     */
    private function additionalStudents(): array
    {
        $records = [
            ['Anaya Shah', 1, '2005-02-08', 'A+', '9000000010'],
            ['Ishaan Patel', 2, '2004-12-17', 'O+', '9000000011'],
            ['Kavya Desai', 3, '2005-07-21', 'B+', '9000000012'],
            ['Rohan Mehta', 4, '2005-05-09', 'AB+', '9000000013'],
            ['Diya Trivedi', 5, '2004-10-30', 'O-', '9000000014'],
            ['Arjun Rao', 1, '2005-01-26', 'A-', '9000000015'],
            ['Mira Joshi', 2, '2004-08-12', 'B-', '9000000016'],
            ['Neel Shah', 3, '2005-04-18', 'AB-', '9000000017'],
            ['Sana Khan', 4, '2005-09-03', 'O+', '9000000018'],
            ['Vivaan Patel', 5, '2004-11-14', 'A+', '9000000019'],
            ['Ira Mehta', 1, '2005-06-27', 'B+', '9000000020'],
            ['Aditya Desai', 2, '2005-03-05', 'O-', '9000000021'],
            ['Myra Shah', 3, '2004-07-19', 'A+', '9000000022'],
            ['Reyansh Joshi', 4, '2005-12-01', 'B-', '9000000023'],
            ['Kiara Rao', 5, '2005-10-11', 'AB+', '9000000024'],
            ['Dhruv Trivedi', 1, '2004-06-22', 'O+', '9000000025'],
            ['Tara Patel', 2, '2005-08-06', 'A-', '9000000026'],
        ];

        $students = [];

        foreach ($records as $index => [$name, $branchId, $dateOfBirth, $bloodGroup, $contactNo]) {
            $userId = $index + 9;
            $enrollmentNo = '230000116' . str_pad((string) ($userId - 1), 3, '0', STR_PAD_LEFT);
            $email = strtolower(str_replace(' ', '.', $name)) . '@example.com';

            $students[] = [
                'user_id' => $userId,
                'name' => $name,
                'username' => $enrollmentNo,
                'email' => $email,
                'branch_id' => $branchId,
                'date_of_birth' => $dateOfBirth,
                'blood_group' => $bloodGroup,
                'contact_no' => $contactNo,
                'address' => ($userId * 3) . ', Sample Road, Ahmedabad',
            ];
        }

        return $students;
    }

    /**
     * Seed five submitted applications for new ID cards.
     *
     * @param array<int, array<string, mixed>> $students
     */
    private function seedNewIdRequests(array $students, string $timestamp): void
    {
        foreach ($students as $index => $student) {
            DB::table('id_requests')->updateOrInsert(
                ['id' => 3001 + $index],
                [
                    'student_id' => $student['user_id'],
                    'request_type' => 'new',
                    'full_name' => $student['name'],
                    'date_of_birth' => $student['date_of_birth'],
                    'blood_group' => $student['blood_group'],
                    'contact_no' => $student['contact_no'],
                    'email' => $student['email'],
                    'address' => $student['address'],
                    'requested_fields' => null,
                    'status' => 'submitted',
                    'rejection_reason' => null,
                    'submitted_at' => '2026-12-30 10:00:00',
                    'reviewed_at' => null,
                    'reviewed_by' => null,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );
        }
    }

    /**
     * Seed a few pending change requests for the admin review screen.
     *
     * @param array<int, array<string, mixed>> $students
     */
    private function seedChangeRequests(array $students, string $timestamp): void
    {
        $changes = [
            [
                'student_index' => 2,
                'status' => 'under_review',
                'fields' => ['contact_no', 'address'],
            ],
            [
                'student_index' => 3,
                'status' => 'under_review',
                'fields' => ['contact_no', 'address'],
            ],
            [
                'student_index' => 4,
                'status' => 'submitted',
                'fields' => ['address'],
            ],
            [
                'student_index' => 5,
                'status' => 'submitted',
                'fields' => ['email'],
            ],
        ];

        foreach ($changes as $index => $change) {
            $student = $students[$change['student_index']];
            $requestId = 2040 + $index;
            $documentId = 12040 + $index;

            DB::table('id_requests')->updateOrInsert(
                ['id' => $requestId],
                [
                    'student_id' => $student['user_id'],
                    'request_type' => 'modification',
                    'full_name' => $student['name'],
                    'date_of_birth' => $student['date_of_birth'],
                    'blood_group' => $student['blood_group'],
                    'contact_no' => $student['contact_no'],
                    'email' => $student['email'],
                    'address' => $student['address'],
                    'requested_fields' => json_encode($change['fields']),
                    'status' => $change['status'],
                    'rejection_reason' => null,
                    'submitted_at' => '2026-12-28 10:00:00',
                    'reviewed_at' => null,
                    'reviewed_by' => null,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            DB::table('documents')->updateOrInsert(
                ['id' => $documentId],
                [
                    'request_id' => $requestId,
                    'document_type' => 'change_proof',
                    'file_name' => 'change-proof-' . $requestId . '.pdf',
                    'file_path' => 'demo/change-proof-' . $requestId . '.pdf',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );
        }
    }
}
