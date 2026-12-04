<?php

namespace App\Http\Controllers;

use App\Models\MediaFolder;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class MediaController extends Controller
{
    /**
     * Get folder contents (folders and files).
     */
    public function index(Request $request)
    {
        $folderId = $request->get('folder_id');
        if ($folderId === 'null' || $folderId === '') {
            $folderId = null;
        }

        $folders = MediaFolder::where('parent_id', $folderId)->orderBy('name')->get();
        // Chỉ lấy cột metadata để danh sách thư viện ảnh tải nhanh, không kéo content_base64
        $files = MediaFile::select(['id', 'folder_id', 'name', 'path', 'mime_type', 'size', 'created_at', 'updated_at'])
            ->where('folder_id', $folderId)
            ->orderBy('name')
            ->get();

        // Build breadcrumbs
        $breadcrumbs = [];
        if ($folderId) {
            $current = MediaFolder::find($folderId);
            while ($current) {
                array_unshift($breadcrumbs, [
                    'id' => $current->id,
                    'name' => $current->name
                ]);
                $current = $current->parent_id ? MediaFolder::find($current->parent_id) : null;
            }
        }

        return response()->json([
            'folders' => $folders,
            'files' => $files,
            'breadcrumbs' => $breadcrumbs,
            'current_folder_id' => $folderId,
            'all_folders' => MediaFolder::orderBy('name')->get()
        ]);
    }

    /**
     * Create a new folder.
     */
    public function createFolder(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:media_folders,id',
        ]);

        $folder = MediaFolder::create([
            'name' => $validated['name'],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'folder' => $folder
        ]);
    }

    /**
     * Delete a folder and all its contents physically.
     */
    public function deleteFolder(MediaFolder $folder)
    {
        $this->deletePhysicalFolderContents($folder);
        $folder->delete();

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * Upload a file into a folder.
     */
    public function upload(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:jpeg,png,jpg,gif,svg,webp,avif|max:10240',
                'folder_id' => 'nullable|exists:media_folders,id',
            ]);
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $safeBase = \Illuminate\Support\Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
                $folderId = $request->get('folder_id') ? (int) $request->get('folder_id') : null;
                $mediaFile = self::storeImageToDatabase($file, $safeBase, $folderId);

                return response()->json([
                    'success' => true,
                    'file' => $mediaFile,
                ]);
            }

            return response()->json(['error' => 'Không tìm thấy tệp để tải lên.'], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Lỗi tải tệp: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a single media file.
     */
    public function destroy(MediaFile $file)
    {
        $physicalPath = public_path($file->path);
        if (File::exists($physicalPath)) {
            File::delete($physicalPath);
        }

        $file->delete();

        return response()->json([
            'success' => true
        ]);
     }

    /**
     * Delete multiple media files.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:media_files,id'
        ]);

        foreach ($validated['ids'] as $id) {
            $file = MediaFile::find($id);
            if ($file) {
                $physicalPath = public_path($file->path);
                if (File::exists($physicalPath)) {
                    File::delete($physicalPath);
                }
                $file->delete();
            }
        }

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * Helper to recursively delete physical files.
     */
    private function deletePhysicalFolderContents(MediaFolder $folder)
    {
        // Delete files in this folder
        foreach ($folder->files as $file) {
            $physicalPath = public_path($file->path);
            if (File::exists($physicalPath)) {
                File::delete($physicalPath);
            }
        }

        // Recursively handle subfolders
        foreach ($folder->children as $subfolder) {
            $this->deletePhysicalFolderContents($subfolder);
        }
    }

    // Trả ảnh nhị phân từ DB kèm cache dài hạn để trình duyệt và Vercel Edge lưu đệm
    public function show(int $id)
    {
        $media = MediaFile::select(['id', 'mime_type', 'content_base64'])->find($id);
        if (!$media || empty($media->content_base64)) {
            abort(404);
        }

        $binary = base64_decode($media->content_base64, true);
        if ($binary === false) {
            abort(404);
        }

        $mime = $media->mime_type ?: 'application/octet-stream';
        $headers = [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ];
        if (str_contains(strtolower($mime), 'svg')) {
            $headers['Content-Security-Policy'] = "default-src 'none'; sandbox";
        }

        return response($binary, 200, $headers);
    }

    // Nén WebP ở thư mục tạm rồi lưu bền vững vào bảng media_files trên DB
    public static function storeImageToDatabase(\Illuminate\Http\UploadedFile $file, string $baseSlug, ?int $folderId = null): MediaFile
    {
        $tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'theq-media';
        $saved = self::saveUploadedImageAsWebp($file, $tmpDir, $baseSlug);
        $fullTmpPath = $tmpDir . DIRECTORY_SEPARATOR . $saved['filename'];

        try {
            $bytes = File::get($fullTmpPath);
        } finally {
            @unlink($fullTmpPath);
        }

        $mediaFile = MediaFile::create([
            'folder_id' => $folderId,
            'name' => $saved['name'],
            'path' => '/uploads/db/0/' . $saved['filename'],
            'mime_type' => $saved['mime'],
            'size' => $saved['size'],
            'content_base64' => base64_encode($bytes),
        ]);
        $mediaFile->update(['path' => '/uploads/db/' . $mediaFile->id . '/' . $saved['filename']]);

        return $mediaFile;
    }

    // Tự động chuyển đổi ảnh PNG/JPG sang định dạng WebP nhẹ chuẩn SEO bằng PHP GD
    public static function saveUploadedImageAsWebp(\Illuminate\Http\UploadedFile $file, string $destDir, string $baseSlug): array
    {
        if (!File::exists($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }
        $ext = strtolower($file->getClientOriginalExtension());
        $origBase = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $stamp = $baseSlug . '-' . time();

        if (in_array($ext, ['jpg', 'jpeg', 'png'], true) && function_exists('imagewebp')) {
            $tmpPath = $file->getRealPath();
            $img = $ext === 'png' ? @imagecreatefrompng($tmpPath) : @imagecreatefromjpeg($tmpPath);
            if ($img !== false) {
                imagepalettetotruecolor($img);
                imagealphablending($img, true);
                imagesavealpha($img, true);
                $webpName = $stamp . '.webp';
                $fullPath = rtrim($destDir, '/\\') . DIRECTORY_SEPARATOR . $webpName;
                if (@imagewebp($img, $fullPath, 82)) {
                    imagedestroy($img);
                    return ['filename' => $webpName, 'name' => $origBase . '.webp', 'mime' => 'image/webp', 'size' => (int) @filesize($fullPath)];
                }
                imagedestroy($img);
            }
        }
        $fallbackName = $stamp . '.' . $ext;
        $mime = $file->getClientMimeType();
        $size = (int) $file->getSize();
        $file->move($destDir, $fallbackName);
        return ['filename' => $fallbackName, 'name' => $file->getClientOriginalName(), 'mime' => $mime, 'size' => $size];
    }
}
