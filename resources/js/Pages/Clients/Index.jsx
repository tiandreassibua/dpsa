import React from "react";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import Container from "@/Components/Container";
import Table from "@/Components/Table";
import Button from "@/Components/Button";
import Pagination from "@/Components/Pagination";
import { Head, usePage } from "@inertiajs/react";
import Search from "@/Components/Search";
import hasAnyPermission from "@/Utils/Permissions";
export default function Index({ auth }) {
    // destruct users props
    const { clients, filters } = usePage().props;

    return (
        <AuthenticatedLayout
            client={auth.client}
            header={
                <h2 className="font-semibold text-xl text-gray-800 leading-tight">
                    Clients
                </h2>
            }
        >
            <Head title={"Clients"} />
            <Container>
                <div className="mb-4 flex items-center justify-between gap-4">
                    {hasAnyPermission(["clients create"]) && (
                        <Button type={"add"} url={route("users.create")} />
                    )}
                    <div className="w-full md:w-4/6">
                        <Search
                            url={route("clients.index")}
                            placeholder={"Search clients data by name..."}
                            filter={filters}
                        />
                    </div>
                </div>
                <Table.Card title={"clients"}>
                    <Table>
                        <Table.Thead>
                            <tr>
                                <Table.Th>#</Table.Th>
                                <Table.Th>Name</Table.Th>
                                <Table.Th>Phone</Table.Th>
                                <Table.Th>Email</Table.Th>
                                <Table.Th>Action</Table.Th>
                            </tr>
                        </Table.Thead>
                        <Table.Tbody>
                            {clients.data.map((client, i) => (
                                <tr key={i}>
                                    <Table.Td>
                                        {++i +
                                            (clients.current_page - 1) *
                                                clients.per_page}
                                    </Table.Td>
                                    <Table.Td>
                                        {client.name}
                                        <div className="text-sm text-gray-400">
                                            {client.email}
                                        </div>
                                    </Table.Td>
                                    <Table.Td>
                                        {client.phone}
                                        <div className="text-sm text-gray-400">
                                            {client.email}
                                        </div>
                                    </Table.Td>
                                    <Table.Td>
                                        {client.name}
                                        <div className="text-sm text-gray-400">
                                            {client.email}
                                        </div>
                                    </Table.Td>
                                </tr>
                            ))}
                        </Table.Tbody>
                    </Table>
                </Table.Card>
                <div className="flex items-center justify-center">
                    {/* {users.last_page !== 1 && (
                        <Pagination links={users.links} />
                    )} */}
                </div>
            </Container>
        </AuthenticatedLayout>
    );
}
