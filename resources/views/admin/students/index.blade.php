@extends('layouts.admin-portal')

@php
    $isAr = session('locale', app()->getLocale()) === 'ar';
@endphp

@section('title', $isAr ? 'إدارة الطلاب' : 'Students Management')

@section('content')
<div class="portal-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="mb-0 fw-bold">
            <i class="fa-solid fa-user-graduate text-success me-1"></i>
            {{ $isAr ? 'إدارة الطلاب' : 'Students Management' }}
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                {{ $isAr ? 'العودة للوحة' : 'Back to Dashboard' }}
            </a>
            <a href="{{ route('admin.students.create') }}" class="btn btn-success btn-sm">
                <i class="fa-solid fa-plus"></i>
                {{ $isAr ? 'إضافة طالب جديد' : 'Add Student' }}
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table portal-table text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ $isAr ? 'الصورة' : 'Photo' }}</th>
                    <th>{{ $isAr ? 'الاسم الكامل' : 'Full Name' }}</th>
                    <th>{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</th>
                    <th>{{ $isAr ? 'رقم الهاتف' : 'Phone' }}</th>
                    <th>{{ $isAr ? 'الملفات' : 'Documents' }}</th>
                    <th>{{ $isAr ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $index => $student)
                    <tr>
                        <td>{{ method_exists($students, 'firstItem') && $students->firstItem() ? $students->firstItem() + $index : $index + 1 }}</td>
                        <td>
                            @if($student->profile_image)
                                <img src="{{ asset('storage/students/profile_images/' . $student->profile_image) }}" alt="" class="rounded-circle object-fit-cover" width="38" height="38">
                            @else
                                <span class="badge bg-secondary rounded-circle p-2">{{ strtoupper(substr($student->full_name, 0, 1)) }}</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $student->full_name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone ?? '-' }}</td>
                        <td>
                            @if($student->documents)
                                <a href="{{ asset('storage/students/documents/' . $student->documents) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="fa-solid fa-file"></i>
                                </a>
                            @else
                                <span class="muted-text">{{ $isAr ? 'لا يوجد' : 'None' }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('{{ $isAr ? 'هل أنت متأكد من الحذف؟' : 'Are you sure?' }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 muted-text">{{ $isAr ? 'لا يوجد طلاب حالياً' : 'No students found' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($students, 'links'))
        <div class="mt-3">
            {{ $students->links() }}
        </div>
    @endif
</div>
@endsection