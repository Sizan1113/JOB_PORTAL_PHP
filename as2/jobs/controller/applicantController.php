<?php
/**
 * controller/applicantController.php
 *
 * Table controller for the `applicants` table. Also owns validation
 * and CV file-upload handling for the public "Apply" form, since that
 * is the only place applicant rows are ever created.
 */

declare(strict_types=1);

namespace JosJobs;

class ApplicantController extends DatabaseTable
{
    protected string $table      = 'applicants';
    protected string $primaryKey = 'id';

    public function find(int $id): ?Applicant
    {
        $row = self::fetchOneRow(
            'SELECT a.*, j.title AS jobTitle
             FROM applicants a
             LEFT JOIN job j ON a.jobId = j.id
             WHERE a.id = ?',
            [$id]
        );

        return $row ? Applicant::fromRow($row) : null;
    }

    /**
     * Find every applicant, optionally filtered by job id or by
     * client id (joined through job.clientId so a client only ever
     * sees applicants for jobs they themselves posted).
     *
     * @param array{jobId?:int, clientId?:int} $filters
     * @return Applicant[]
     */
    public function findAll(array $filters = []): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['jobId'])) {
            $where[]  = 'a.jobId = ?';
            $params[] = (int) $filters['jobId'];
        }

        if (!empty($filters['clientId'])) {
            $where[]  = 'j.clientId = ?';
            $params[] = (int) $filters['clientId'];
        }

        $sql = 'SELECT a.*, j.title AS jobTitle
                FROM applicants a
                LEFT JOIN job j ON a.jobId = j.id';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY a.id DESC';

        $rows = self::fetchAllRows($sql, $params);

        return array_map(fn (array $row) => Applicant::fromRow($row), $rows);
    }

    /**
     * Validate and persist a new application, including the CV upload.
     *
     * @param array<string, mixed> $postData Raw $_POST
     * @param array<string, mixed> $fileData Raw $_FILES
     * @return array{0: bool, 1: string[]} [$success, $errors]
     */
    public function submitApplication(int $jobId, array $postData, array $fileData): array
    {
        $errors = [];

        $name    = trim($postData['name'] ?? '');
        $email   = trim($postData['email'] ?? '');
        $details = trim($postData['details'] ?? '');

        if ($name === '') {
            $errors[] = 'Your name is required.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        }
        if ($details === '') {
            $errors[] = 'Please tell us a little about why you are applying.';
        }

        $storedCvName = null;

        if (!empty($fileData['cv']['name'])) {
            $storedCvName = $this->handleCvUpload($fileData['cv'], $errors);
        }

        if ($errors) {
            return [false, $errors];
        }

        self::executeWrite(
            'INSERT INTO applicants (name, email, details, jobId, cv) VALUES (?, ?, ?, ?, ?)',
            [$name, $email, $details, $jobId, $storedCvName]
        );

        return [true, []];
    }

    /**
     * Validate and move an uploaded CV file into the uploads
     * directory. Returns the stored filename, or null and appends to
     * $errors on failure.
     *
     * @param array<string, mixed> $file Single entry from $_FILES
     * @param string[] $errors Passed by reference, appended to on failure
     */
    private function handleCvUpload(array $file, array &$errors): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'There was a problem uploading your CV. Please try again.';
            return null;
        }

        if ($file['size'] > Config::CV_MAX_BYTES) {
            $errors[] = 'Your CV file is too large (5MB maximum).';
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, Config::CV_ALLOWED_EXT, true)) {
            $errors[] = 'Your CV must be a PDF or Word document.';
            return null;
        }

        if (!is_dir(Config::CV_UPLOAD_DIR)) {
            mkdir(Config::CV_UPLOAD_DIR, 0755, true);
        }

        $storedName  = uniqid('cv_', true) . '.' . $ext;
        $destination = Config::CV_UPLOAD_DIR . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $errors[] = 'Your CV could not be saved. Please try again.';
            return null;
        }

        return $storedName;
    }
}
