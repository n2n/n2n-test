<?php

namespace n2n\test;

use n2n\io\managed\File;
use n2n\io\managed\impl\TmpFileManager;
use n2n\util\ex\ExUtils;

class FileTestEnv {
	private const PDF_CONTENT_BIN =
			"%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n2 0 obj\n" .
			"<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n3 0 obj\n" .
			"<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R " .
			">>\nendobj\n4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n5 0 obj\n" .
			"<< /Length 41 >>\nstream\nBT\n/F1 24 Tf\n50 780 Td\n(Holeradio) Tj\nET\nendstream\nendobj\nxref\n0 6\n" .
			"0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n" .
			"0000000311 00000 n \ntrailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n401\n%%EOF\n";
	/**
	 * Erzeugt ein einseitiges A4-PDF mit Text (Helvetica).
	 */
	public function tmpPdfFile(string $fileName = 'sample.pdf'): File {
		$file = TestEnv::lookup(TmpFileManager::class)->createFile($fileName);
		ExUtils::try(fn () => $file->getFileSource()->createOutputStream()->write(self::PDF_CONTENT_BIN)->flush()->close());
		return $file;
	}

	private function tmpPngFile(string $fileName = 'sample.png'): File {
		$file = TestEnv::lookup(TmpFileManager::class)->createFile($fileName);
		$img = imagecreatetruecolor(1, 1);
		imagepng($img, (string) $file->getFileSource()->getFsPath());
		imagedestroy($img);

		return $file;
	}
}